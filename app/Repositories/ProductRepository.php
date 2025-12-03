<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductRepository
{
    protected $model;
    protected $request;

    public function __construct(Product $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
    }

    /**
     * Scope: Chỉ lấy sản phẩm HIỂN THỊ (is_visible = true)
     */
    private function visible()
    {
        return $this->model->where('is_visible', true);
    }

    // ==========================================================
    // 🧩 CÁC HÀM LỌC
    // ==========================================================

    private function applyBaseFilters($query)
    {
        // 1. Lọc theo LOẠI SẢN PHẨM
        if ($this->request->has('subcategories') && !empty($this->request->get('subcategories'))) {
            $subcategories = $this->request->get('subcategories');
            $subcategorySlugs = array_map(fn($s) => Str::slug($s), $subcategories);
            $query->whereIn('subcategory_slug', $subcategorySlugs);
        }

        // 2. Lọc theo KÍCH CỠ
        if ($this->request->has('sizes') && !empty($this->request->get('sizes'))) {
            $sizes = $this->request->get('sizes');
            $query->where(function ($q) use ($sizes) {
                foreach ($sizes as $size) {
                    $q->orWhereJsonContains('sizes', $size);
                }
            });
        }

        // 3. Lọc theo MÀU SẮC
        if ($this->request->has('colors') && !empty($this->request->get('colors'))) {
            $colors = $this->request->get('colors');
            $query->where(function ($q) use ($colors) {
                foreach ($colors as $color) {
                    $q->orWhereJsonContains('colors', $color);
                }
            });
        }

        // 4. Lọc theo GIÁ
        if ($this->request->has('price') && !empty($this->request->get('price'))) {
            $priceRange = explode('-', $this->request->get('price'));
            
            if (count($priceRange) == 2) {
                $minPrice = (int)$priceRange[0];
                $maxPrice = (int)$priceRange[1];
                
                $query->where(function ($q) use ($minPrice, $maxPrice) {
                    $q->where(function ($sub) use ($minPrice, $maxPrice) {
                        $sub->where('is_sale', true)
                            ->where('sale_price', '>', 0)
                            ->where('sale_price', '>=', $minPrice)
                            ->where('sale_price', '<=', $maxPrice);
                    })
                    ->orWhere(function ($sub) use ($minPrice, $maxPrice) {
                        $sub->where(function($s) {
                                $s->where('is_sale', false)
                                  ->orWhere('sale_price', '<=', 0)
                                  ->orWhereNull('sale_price');
                            })
                            ->where('price', '>=', $minPrice)
                            ->where('price', '<=', $maxPrice);
                    });
                });
            }
        }

        return $query;
    }

    // ==========================================================
    // CÁC HÀM LẤY SẢN PHẨM
    // ==========================================================

    public function getNewArrivals()
    {
        $query = $this->visible()->newArrival();
        $query = $this->applyBaseFilters($query);
        return $query->get();
    }

    public function getSales()
    {
        $query = $this->visible()->sale();
        $query = $this->applyBaseFilters($query);
        return $query->get();
    }

    public function getHotProducts()
    {
        $query = $this->visible()->withTag('hot');
        $query = $this->applyBaseFilters($query);
        return $query->get();
    }

    public function getRandomProducts(int $limit = 8)
    {
        return $this->visible()->inRandomOrder()->limit($limit)->get();
    }

    public function byCategory(string $category)
    {
        $query = $this->visible()->where('category_slug', Str::slug($category));
        $query = $this->applyBaseFilters($query);
        return $query->get();
    }

    public function byCategoryAndType(string $category, string $type)
    {
        $query = $this->visible()
            ->where('category_slug', Str::slug($category))
            ->byCategoryType($type);
        $query = $this->applyBaseFilters($query);
        return $query->get();
    }

    public function bySubcategory(string $category, string $subcategory)
    {
        $query = $this->visible()
            ->where('category_slug', Str::slug($category))
            ->where('subcategory_slug', Str::slug($subcategory));
        $query = $this->applyBaseFilters($query);
        return $query->get();
    }

    public function findOrFail(int $id)
    {
        return $this->model->findOrFail($id);
    }

    
    // ==========================================================
    // 🆕 HÀM TÌM KIẾM
    // ==========================================================
    
    public function search(string $keyword, ?int $limit = null)
    {
        $query = $this->visible();
        
        $query->where(function($q) use ($keyword) {
            $q->where('name', 'LIKE', "%{$keyword}%")
              ->orWhere('description', 'LIKE', "%{$keyword}%")
              ->orWhereJsonContains('tags', $keyword);
        });
        
        $query->orderByRaw("
            CASE 
                WHEN LOWER(name) = LOWER(?) THEN 1
                WHEN LOWER(name) LIKE LOWER(?) THEN 2
                WHEN LOWER(name) LIKE LOWER(?) THEN 3
                ELSE 4
            END
        ", [
            $keyword,
            $keyword . '%',
            '%' . $keyword . '%'
        ]);
        
        $query->orderByDesc('is_new_arrival')
              ->orderByDesc('is_sale');
        
        if ($limit) {
            $query->limit($limit);
        }
        
        return $query->get();
    }

    // ==========================================================
    // 🆕 HÀM LẤY SẢN PHẨM TƯƠNG TỰ
    // ==========================================================
    
    /**
     * Lấy sản phẩm tương tự dựa trên:
     * 1. Cùng subcategory (ưu tiên cao nhất)
     * 2. Loại trừ sản phẩm hiện tại
     * 3. Chỉ lấy sản phẩm còn hàng
     * 
     * @param Product $product Sản phẩm hiện tại
     * @param int $limit Số lượng sản phẩm tương tự (mặc định 6)
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getRelatedProducts(Product $product, int $limit = 6)
    {
        $query = $this->visible();
        
        // 1. Cùng subcategory, khác sản phẩm hiện tại
        $query->where('subcategory_slug', $product->subcategory_slug)
              ->where('id', '!=', $product->id);
        
        // 2. Ưu tiên sản phẩm mới và sale
        $query->orderByRaw('
            CASE 
                WHEN is_new_arrival = 1 AND is_sale = 1 THEN 1
                WHEN is_new_arrival = 1 THEN 2
                WHEN is_sale = 1 THEN 3
                ELSE 4
            END
        ');
        
        // 3. Sắp xếp ngẫu nhiên trong mỗi nhóm
        $query->inRandomOrder();
        
        // 4. Giới hạn số lượng
        $query->limit($limit);
        
        return $query->get();
    }
}