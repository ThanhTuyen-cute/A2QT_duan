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
     * 🆕 TRANG TẠO SẢN PHẨM MỚI
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * ✨ LƯU SẢN PHẨM MỚI
     */
    public function store(Request $request)
    {
        try {
            // 1. Validate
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

            // 2. Xử lý slugs
            $slug = Str::slug($request->name);

            // 3. Colors và Sizes
            $colors = $request->input('colors', []);
            $sizes = $request->input('sizes', []);

            // 4. Xử lý Inventory
            $inventory = $this->generateInventory($colors, $sizes, (int)$request->total_stock);

            // 5. Xử lý Images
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

            // 6. Tạo sản phẩm
            Product::create([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'long_description' => $request->long_description,
                'category_slug' => $request->category_slug,
                'subcategory_slug' => $request->subcategory_slug,
                'price' => (float)$request->price,
                'sale_price' => $request->sale_price ? (float)$request->sale_price : null,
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
     * ✨ XÓA SẢN PHẨM
     */
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // TODO: Xóa ảnh từ Supabase (optional)
            
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Đã xóa sản phẩm thành công'
            ]);
            
        } catch (\Exception $e) {
            Log::error("Lỗi xóa sản phẩm: " . $e->getMessage());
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
     * ✅ CẬP NHẬT SẢN PHẨM (ĐÃ CÓ VALIDATION KHO)
     */
    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // 1. Validate
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'short_description' => 'nullable|string|max:500',
                'category_slug' => 'required|string',
                'subcategory_slug' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'sale_price' => 'nullable|numeric|min:0',
                'total_stock' => 'required|integer|min:0',
                'colors' => 'nullable|string',
                'sizes' => 'nullable|string',
                'thumb_url' => 'required|string',
                'gallery_urls' => 'nullable|string',
                'color_images_map' => 'nullable|string',
            ]);

            // 2. Xử lý slugs
            $slug = Str::slug($request->name);

            // 3. Decode JSON string từ textarea
            $colors = $request->input('colors') 
                ? json_decode($request->input('colors'), true) 
                : [];
            $sizes = $request->input('sizes') 
                ? json_decode($request->input('sizes'), true) 
                : [];

            // 4. ✅ VALIDATION: Kiểm tra khi giảm kho
            $newTotalStock = (int)$request->total_stock;
            $currentTotalStock = $product->total_stock;
            
            if ($newTotalStock < $currentTotalStock) {
                // Kiểm tra có đơn hàng đang chờ không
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

            // 5. Xử lý Inventory
            $inventory = $this->generateInventory($colors, $sizes, $newTotalStock);

            // 6. Xử lý Images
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

            // 7. Update sản phẩm
            $product->update([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'category_slug' => $request->category_slug,
                'subcategory_slug' => $request->subcategory_slug,
                'price' => (float)$request->price,
                'sale_price' => $request->sale_price ? (float)$request->sale_price : null,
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

    // ==========================================
    // HELPER: TỰ ĐỘNG PHÂN BỔ INVENTORY
    // ==========================================
    private function generateInventory(array $colors, array $sizes, int $totalStock)
    {
        if (empty($colors) || empty($sizes) || $totalStock <= 0) {
            return ['default' => $totalStock];
        }

        $inventory = [];
        $combinations = count($colors) * count($sizes);
        $stockPerItem = floor($totalStock / $combinations);

        foreach ($colors as $color) {
            foreach ($sizes as $size) {
                $key = "{$color}-{$size}";
                $inventory[$key] = $stockPerItem;
            }
        }

        return $inventory;
    }
}