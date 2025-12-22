<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class AdminProductController extends Controller
{
    /**
     * TRANG QUẢN LÝ SẢN PHẨM
     */
    public function manage(Request $request)
    {
        $filter = $request->get('filter', 'visible');
        
        $query = Product::query();
        
        if ($filter === 'visible') {
            $query->where('is_visible', true);
        } elseif ($filter === 'hidden') {
            $query->where('is_visible', false);
        }
        
        $products = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('admin.products.manage', compact('products', 'filter'));
    }

    /**
     * TRANG TẠO SẢN PHẨM MỚI
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * LƯU SẢN PHẨM MỚI
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'long_description' => 'nullable|string',
                'category_slug' => 'required|string',
                'subcategory_slug' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'total_stock' => 'required|integer|min:0',
                'colors' => 'nullable|array',
                'sizes' => 'nullable|array',
                'thumb_url' => 'required|string',
                'gallery_urls' => 'nullable|string',
                'color_images_map' => 'nullable|string',
            ]);

            $slug = Str::slug($request->name);
            $colors = $request->input('colors', []);
            $sizes = $request->input('sizes', []);
            $inventory = $this->generateInventory($colors, $sizes, (int)$request->total_stock);

            $image_url = $request->input('thumb_url');
            $gallery_urls = $request->input('gallery_urls') 
                ? json_decode($request->input('gallery_urls'), true) 
                : [];
            
            $color_images_map = $request->input('color_images_map') 
                ? json_decode($request->input('color_images_map'), true) 
                : [];
            
            $images = [
                'default' => $image_url,
                'colors' => $color_images_map,
                'gallery' => $gallery_urls,
            ];

            $price = (float) $request->price;
            $salePrice = $request->sale_price ? (float) $request->sale_price : 0;
            $isSale = ($salePrice > 0 && $salePrice < $price) ? 1 : 0;

            if (!$isSale) {
                $salePrice = null;
            }

            Product::create([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'long_description' => $request->long_description,
                'category_slug' => $request->category_slug,
                'subcategory_slug' => $request->subcategory_slug,
                'price' => (float)$request->price,
                'sale_price' => $request->sale_price ? (float)$request->sale_price : null,
                'is_sale' => $isSale,
                'colors' => $colors,
                'sizes' => $sizes,
                'images' => $images,
                'is_new_arrival' => $request->has('is_new_arrival'),
                'track_inventory' => $request->has('track_inventory'),
                'inventory' => $inventory,
                'is_visible' => true,
            ]);

            return redirect()->route('admin.products.manage')
                           ->with('success', 'Tạo sản phẩm thành công!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error("Lỗi tạo sản phẩm: " . $e->getMessage());
            return back()->with('error', 'Lỗi Server: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * ẨN/HIỆN SẢN PHẨM
     */
    public function toggleVisibility($id)
    {
        try {
            $product = Product::findOrFail($id);
            $newStatus = !$product->is_visible;
            
            $product->update(['is_visible' => $newStatus]);

            return response()->json([
                'success' => true,
                'message' => $newStatus ? 'Đã hiển thị sản phẩm' : 'Đã ẩn sản phẩm',
                'is_visible' => $newStatus
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * TRANG CHỈNH SỬA SẢN PHẨM
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.edit', compact('product'));
    }

    /**
     * CẬP NHẬT SẢN PHẨM
     */
    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'short_description' => 'nullable|string|max:500',
                'category_slug' => 'required|string',
                'subcategory_slug' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'total_stock' => 'required|integer|min:0',
                'colors' => 'nullable|array', 
                'sizes' => 'nullable|array',
                'thumb_url' => 'required|string',
                'gallery_urls' => 'nullable|string',
                'color_images_map' => 'nullable|string',
            ]);

            $slug = Str::slug($request->name);
            $colors = $request->input('colors', []);
            $sizes = $request->input('sizes', []);

            // KIỂM TRA KHO
            $newTotalStock = (int)$request->total_stock;
            $currentTotalStock = $product->total_stock;
            
            if ($newTotalStock < $currentTotalStock) {
                $pendingQty = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', function($q) {
                        $q->whereIn('status', ['pending', 'processing', 'shipping']);
                    })
                    ->sum('quantity');
                
                $availableToReduce = $currentTotalStock - $pendingQty;
                
                if ($newTotalStock < $availableToReduce) {
                    return back()->with('error', 
                        "⚠️ Không thể giảm kho xuống {$newTotalStock}! " .
                        "Hiện có {$pendingQty} sản phẩm đang trong đơn hàng. " .
                        "Kho tối thiểu phải là {$availableToReduce}."
                    )->withInput();
                }
            }

            $inventory = $this->generateInventory($colors, $sizes, $newTotalStock);

            $image_url = $request->input('thumb_url');
            $gallery_urls = $request->input('gallery_urls') 
                ? json_decode($request->input('gallery_urls'), true) 
                : [];

            $color_images_map = $request->input('color_images_map') 
                ? json_decode($request->input('color_images_map'), true) 
                : [];
            
            $images = [
                'default' => $image_url,
                'colors' => $color_images_map,
                'gallery' => $gallery_urls,
            ];

            $price = (float) $request->price;
            $salePrice = $request->sale_price ? (float) $request->sale_price : 0;
            $isSale = ($salePrice > 0 && $salePrice < $price) ? 1 : 0;

            if (!$isSale) {
                $salePrice = null;
            }

            $product->update([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'category_slug' => $request->category_slug,
                'subcategory_slug' => $request->subcategory_slug,
                'price' => (float)$request->price,
                'sale_price' => $request->sale_price ? (float)$request->sale_price : null,
                'is_sale' => $isSale,
                'colors' => $colors, 
                'sizes' => $sizes,
                'images' => $images,
                'is_visible' => $request->has('is_visible'),
                'is_new_arrival' => $request->has('is_new_arrival'),
                'track_inventory' => $request->has('track_inventory'),
                'inventory' => $inventory,
            ]);

            return redirect()->route('admin.products.manage')
                           ->with('success', 'Cập nhật sản phẩm thành công!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
            
        } catch (\Exception $e) {
            Log::error("Lỗi cập nhật sản phẩm: " . $e->getMessage());
            return back()->with('error', 'Lỗi Server: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * CẬP NHẬT SỐ LƯỢNG TỒN KHO
     */
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'new_total_stock' => 'required|integer|min:0'
        ], [
            'new_total_stock.required' => 'Vui lòng nhập số lượng',
            'new_total_stock.integer' => 'Số lượng phải là số nguyên',
            'new_total_stock.min' => 'Số lượng không được âm'
        ]);

        try {
            $product = Product::findOrFail($id);
            $newTotalStock = (int) $request->new_total_stock;
            $currentTotalStock = $product->total_stock;

            if ($newTotalStock < $currentTotalStock) {
                $pendingQty = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', function($q) {
                        $q->whereIn('status', ['pending', 'processing', 'shipping']);
                    })
                    ->sum('quantity');

                $availableStock = $currentTotalStock - $pendingQty;

                if ($newTotalStock < $pendingQty) {
                    return response()->json([
                        'success' => false,
                        'message' => "⚠️ Không thể giảm kho xuống {$newTotalStock}! Hiện có {$pendingQty} sản phẩm đang trong đơn hàng. Kho tối thiểu phải là {$pendingQty}."
                    ], 400);
                }
            }

            $inventory = $this->redistributeInventory(
                $product->colors ?? [],
                $product->sizes ?? [],
                $newTotalStock
            );

            $product->update(['inventory' => $inventory]);
            $product->updateVisibility();

            return response()->json([
                'success' => true,
                'message' => '✅ Đã cập nhật kho thành công!',
                'new_total_stock' => $newTotalStock,
                'inventory' => $inventory
            ]);

        } catch (\Exception $e) {
            Log::error("Lỗi cập nhật kho: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * HELPER: Phân bổ lại kho theo màu-size
     */
    private function redistributeInventory(array $colors, array $sizes, int $totalStock)
    {
        if (empty($colors) || empty($sizes) || $totalStock <= 0) {
            return ['default' => $totalStock];
        }

        $inventory = [];
        $combinations = count($colors) * count($sizes);
        $stockPerItem = floor($totalStock / $combinations);
        $remainder = $totalStock % $combinations;

        $index = 0;
        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                $key = "{$color}-{$size}";
                $inventory[$key] = $stockPerItem + ($index < $remainder ? 1 : 0);
                $index++;
            }
        }

        return $inventory;
    }

    /**
     * HELPER: Tạo inventory cho sản phẩm mới
     */
    private function generateInventory($colors, $sizes, $totalStock)
    {
        if (!is_array($colors)) $colors = [];
        if (!is_array($sizes)) $sizes = [];

        $inventory = [];
        
        $keys = [];
        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                $keys[] = trim($color) . '-' . trim($size);
            }
        }

        $variantCount = count($keys);

        if ($variantCount == 0) {
            return [];
        }

        $baseQty = floor($totalStock / $variantCount); 
        $remainder = $totalStock % $variantCount;

        foreach ($keys as $index => $key) {
            $qty = $baseQty;

            if ($remainder > 0) {
                $qty += 1;
                $remainder--;
            }

            $inventory[$key] = $qty;
        }

        return $inventory;
    }
}