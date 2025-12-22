<?php

namespace App\Helpers;

class ProductHelper
{
    /**
     * Lấy URL ảnh sản phẩm từ Supabase
     * ✅ ĐÃ TỐI ƯU: Loại bỏ logic phức tạp, chỉ ghép URL trực tiếp
     */
    public static function getImageUrl($product, $specificColor = null)
    {
        // 1. Decode JSON
        $images = is_string($product->images) 
            ? json_decode($product->images, true) 
            : $product->images;
        
        $images = $images ?? [];
        $fileName = null;

        // 2. Logic lấy tên file
        if (isset($images['default'])) {
            // Cấu trúc mới (Có chia màu)
            if ($specificColor && isset($images['colors'][$specificColor])) {
                $fileName = $images['colors'][$specificColor][0] ?? $images['default'];
            } else {
                $fileName = $images['default'];
            }
        } elseif (isset($images[0])) {
            // Cấu trúc cũ (Mảng phẳng)
            $fileName = $images[0];
        } else {
            $fileName = $product->image_url ?? null;
        }

        if (!$fileName) {
            return null;
        }

        // 3. ✅ GHÉP URL ĐƠN GIẢN - Loại bỏ mọi prefix không cần thiết
        $baseUrl = env('SUPABASE_PRODUCT_BASE_URL');
        
        if (!$baseUrl) {
            return null;
        }

        // Chuẩn hóa: Loại bỏ dấu / ở đầu fileName
        $cleanFileName = ltrim($fileName, '/');
        
        // Loại bỏ prefix "products/" hoặc "gallery/" nếu có
        $cleanFileName = preg_replace('/^(products|gallery)\//', '', $cleanFileName);
        
        // Ghép URL cuối cùng
        return rtrim($baseUrl, '/') . '/' . $cleanFileName;
    }

    /**
     * Lấy danh sách TẤT CẢ hình ảnh để hiển thị trong trang chi tiết
     */
    public static function getGalleryImages($product): array
{
    // 1. Decode JSON  ← DECODE: String → Array
    $images = is_string($product->images)
        ? json_decode($product->images, true)
        : $product->images;
    
    $images = $images ?? [];
    $fileNames = [];

    // 2. Lấy danh sách tên file
    if (isset($images['default'])) {
        // Cấu trúc mới: Ảnh chính (default) + Gallery
        $fileNames[] = $images['default']; // Ảnh chính luôn là ảnh đầu tiên
        if (isset($images['gallery']) && is_array($images['gallery'])) {
            // Loại bỏ ảnh default khỏi gallery nếu nó bị lặp lại, rồi gộp vào
            $gallery = array_filter($images['gallery'], fn($f) => $f !== $images['default']);
            $fileNames = array_merge($fileNames, $gallery);
        }
    } elseif (is_array($images) && !empty($images)) {
        // Cấu trúc cũ: Mảng phẳng của tên file (ảnh đầu tiên là ảnh chính)
        $fileNames = $images;
    } else {
        // Trường hợp chỉ có image_url (fallback)
        if ($product->image_url) {
            $fileNames[] = $product->image_url;
        }
    }

    // 3. GHÉP URL - Dùng logic tương tự getImageUrl
    $baseUrl = env('SUPABASE_PRODUCT_BASE_URL');
    
    if (!$baseUrl) {
        return [];
    }

    // Chuyển tên file thành URL
    return array_map(function($fileName) use ($baseUrl) {
        if (empty($fileName)) return null;
        // Chuẩn hóa: Loại bỏ dấu / ở đầu fileName
        $cleanFileName = ltrim($fileName, '/');
        // Loại bỏ prefix "products/" hoặc "gallery/" nếu có
        $cleanFileName = preg_replace('/^(products|gallery)\//', '', $cleanFileName);
        return $baseUrl . '/' . $cleanFileName;
    }, array_filter($fileNames));
}
    
    public static function getImagesByColorMap($product)
    {
        $images = is_string($product->images) ? json_decode($product->images, true) : $product->images;
        $baseUrl = rtrim(env('SUPABASE_PRODUCT_BASE_URL', ''), '/');
        $map = [];

        if (isset($images['colors']) && is_array($images['colors'])) {
            foreach ($images['colors'] as $color => $files) {
                if (is_array($files)) {
                    $map[$color] = array_map(function($f) use ($baseUrl) {
                        $cleanF = ltrim($f, '/');
                        $cleanF = preg_replace('/^(products|gallery)\//', '', $cleanF);
                        return $baseUrl . '/' . $cleanF;
                    }, $files);
                }
            }
        }
        
        return $map;
    }

    /**
     * Parse colors - Trả về TẤT CẢ màu
     */
    public static function getColors($product)
    {
        $raw = $product->colors ?? [];
        return is_string($raw) ? json_decode($raw, true) : $raw;
    }
    
    /**
     * Parse sizes - Trả về TẤT CẢ size
     */
    public static function getSizes($product, ?string $selectedColor = null)
    {
        $raw = $product->sizes ?? [];
        return is_string($raw) ? json_decode($raw, true) : $raw;
    }

    /**
     * Kiểm tra sản phẩm có giảm giá
     */
    public static function hasDiscount($product)
    {
        return isset($product->sale_price) 
            && $product->sale_price > 0
            && $product->sale_price < $product->price;
    }
    
    /**
     * Lấy giá hiển thị
     */
    public static function getDisplayPrice($product)
    {
        return self::hasDiscount($product) 
            ? $product->sale_price 
            : $product->price;
    }
    
    /**
     * Format giá VND
     */
    public static function formatPrice($price)
    {
        return number_format($price, 0, ',', '.') . ' VNĐ';
    }
    
    /**
     * Lấy HTML giá (có strikethrough nếu giảm giá)
     */
    public static function getPriceHtml($product)
    {
        $hasDiscount = self::hasDiscount($product);
        
        if ($hasDiscount) {
            return sprintf(
                '<span class="text-danger" style="font-weight: 900; font-size: 1.1rem;">%s</span> <del class="text-muted small" style="font-weight: 400; font-size: 1.1rem; margin-left: 10px; ">%s</del>',
                self::formatPrice($product->sale_price),
                self::formatPrice($product->price)
            );
        }
        
        return sprintf(
            '<span class="text-dark" style="font-weight: 900; font-size: 1.1rem;">%s</span>',
            self::formatPrice($product->price)
        );
    }
    
    /**
     * Lấy color hex từ tên màu
     */
    public static function getColorHex($colorName)
    {
        $colorMap = config('color', []);
        return $colorMap[$colorName] ?? '#cccccc';
    }
}