<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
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
     * ✨ LƯU SẢN PHẨM MỚI - NHẬN TÊN FILE TỪ SUPABASE
     */
    public function store(Request $request)
    {
        try {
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
                'colors' => 'nullable|array', // SỬA TẠI ĐÂY: Từ string -> array
                'sizes' => 'nullable|array',   // SỬA TẠI ĐÂY: Từ string -> array
                'thumb_url' => 'required|string', // Tên file tương đối từ Supabase
                'gallery_urls' => 'nullable|string', // JSON array string
                'color_images_map' => 'nullable|string', // ✨ BỔ SUNG: Map ảnh theo màu
            ]);

            // Xử lý slugs
            $slug = Str::slug($request->name);

            // Xử lý Colors và Sizes (Decode từ JSON string)
            $colors = $request->input('colors', []); // SỬA TẠI ĐÂY: Bỏ json_decode
            $sizes = $request->input('sizes', []);   // SỬA TẠI ĐÂY: Bỏ json_decode

            // Xử lý Inventory
            $inventory = $this->generateInventory($colors, $sizes, (int)$request->total_stock);

            // Xử lý Images
            $image_url = $request->input('thumb_url');
            $gallery_urls = $request->input('gallery_urls') ? json_decode($request->input('gallery_urls'), true) : [];
            
            // ✨ BỔ SUNG: Lấy Map ảnh theo màu
            $color_images_map = $request->input('color_images_map') 
                ? json_decode($request->input('color_images_map'), true) 
                : [];
            
            // Xây dựng JSON cho cột 'images'
            $images = [
                'default' => $image_url,
                'colors' => $color_images_map, // ✨ THÊM VÀO ĐÂY
                'gallery' => $gallery_urls,
            ];

            // Tạo sản phẩm
            Product::create([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'category_slug' => $request->category_slug,
                'subcategory_slug' => $request->subcategory_slug,
                'price' => (float)$request->price,
                'sale_price' => (float)$request->sale_price,
                'total_stock' => (int)$request->total_stock,
                'colors' => $colors,       // Laravel tự cast sang JSON nhờ Model
                'sizes' => $sizes,         // Laravel tự cast sang JSON nhờ Model
                'images' => $images,       // Laravel tự cast sang JSON nhờ Model
                'is_new_arrival' => $request->has('is_new_arrival'),
                'track_inventory' => $request->has('track_inventory'),
                'inventory' => $inventory, // Laravel tự cast sang JSON nhờ Model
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
     * NOTE: Ảnh trên Supabase cần xóa thủ công hoặc dùng API
     */
    public function destroy($id)
    {
        try {
            $product = Product::findOrFail($id);
            
            // ✨ TODO: Xóa ảnh từ Supabase (optional)
            // Nếu cần xóa ảnh, có thể dùng Supabase API hoặc để admin tự xóa thủ công
            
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
    public function edit(Product $product)
    {
        // Decode JSON images để truyền sang view
        if (is_string($product->images)) {
            $product->images = json_decode($product->images, true);
        }
        if (is_string($product->colors)) {
            $product->colors = json_decode($product->colors, true);
        }
        if (is_string($product->sizes)) {
            $product->sizes = json_decode($product->sizes, true);
        }
        
        return view('admin.products.edit', compact('product'));
    }

    /**
     * CẬP NHẬT SẢN PHẨM
     */
    public function update(Request $request, Product $product)
    {
        try {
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
                'colors' => 'nullable|string', // JSON string
                'sizes' => 'nullable|string', // JSON string
                'thumb_url' => 'required|string', // Tên file tương đối từ Supabase
                'gallery_urls' => 'nullable|string', // JSON array string
                'color_images_map' => 'nullable|string', // ✨ BỔ SUNG: Map ảnh theo màu
            ]);

            // Xử lý slugs
            $slug = Str::slug($request->name);

            // Xử lý Colors và Sizes (Decode từ JSON string)
            $colors = $request->input('colors') ? json_decode($request->input('colors'), true) : [];
            $sizes = $request->input('sizes') ? json_decode($request->input('sizes'), true) : [];

            // Xử lý Inventory (Tạo lại nếu có thay đổi màu/size/stock)
            $inventory = $this->generateInventory($colors, $sizes, (int)$request->total_stock);

            // Xử lý Images
            $image_url = $request->input('thumb_url');
            $gallery_urls = $request->input('gallery_urls') ? json_decode($request->input('gallery_urls'), true) : [];

            // ✨ BỔ SUNG: Lấy Map ảnh theo màu
            $color_images_map = $request->input('color_images_map') 
                ? json_decode($request->input('color_images_map'), true) 
                : [];
            
            // Xây dựng JSON cho cột 'images'
            $images = [
                'default' => $image_url,
                'colors' => $color_images_map, // ✨ THÊM VÀO ĐÂY
                'gallery' => $gallery_urls,
            ];

            // Cập nhật sản phẩm
            $product->update([
                'name' => $request->name,
                'slug' => $slug,
                'description' => $request->description,
                'short_description' => $request->short_description,
                'category_slug' => $request->category_slug,
                'subcategory_slug' => $request->subcategory_slug,
                'price' => (float)$request->price,
                'sale_price' => (float)$request->sale_price,
                'total_stock' => (int)$request->total_stock,
                'colors' => json_encode($colors),
                'sizes' => json_encode($sizes),
                'images' => json_encode($images), // Lưu cấu trúc mới
                'is_visible' => $request->has('is_visible'),
                'is_new_arrival' => $request->has('is_new_arrival'),
                'track_inventory' => $request->has('track_inventory'),
                
                'inventory' => json_encode($inventory),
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