<?php

namespace App\Services;

use Illuminate\Support\Str;

class CategoryService
{   
    // BẢNG CHUYỂN ĐỔI DANH MỤC CHÍNH
    private $categoryNames = [
        'nam' => 'Nam',
        'nu' => 'Nữ',
        'phu-kien' => 'Phụ Kiện'
    ];

    // BẢNG CHUYỂN ĐỔI NHÓM DANH MỤC (4 nhóm cho Nam/Nữ)
    private $categoryTypeMappings = [
        // NAM
        'ao' => [
            'display' => 'Áo',
            'subcategories' => ['ao-thun', 'ao-so-mi', 'ao-sweater'],
        ],
        'ao-khoac' => [
            'display' => 'Áo Khoác',
            'subcategories' => ['ao-cardigan', 'ao-hoodie', 'ao-khoac', 'ao-khoac-ngoai'],
        ],
        'quan' => [
            'display' => 'Quần',
            'subcategories' => ['quan-short', 'quan-tay', 'quan-jeans', 'quan-kaki'],
        ],
        'giay' => [
            'display' => 'Giày',
            'subcategories' => ['giay-sneaker', 'giay-sandal', 'giay-boots'],
        ],
        
        // NỮ (có thêm áo kiểu, crop-top và váy)
        'ao-nu' => [
            'display' => 'Áo',
            'subcategories' => ['ao-thun', 'ao-so-mi', 'ao-sweater', 'ao-kieu', 'ao-crop-top'],
        ],
        'ao-khoac-nu' => [
            'display' => 'Áo Khoác',
            'subcategories' => ['ao-cardigan', 'ao-hoodie', 'ao-khoac-ngoai', 'ao-khoac-blazer', 'ao-khoac-jean'],
        ],
        'quan-vay' => [
            'display' => 'Quần & Váy',
            'subcategories' => ['quan-short', 'quan-tay', 'quan-jeans', 'vay'],
        ],
        'giay-nu' => [
            'display' => 'Giày',
            'subcategories' => ['giay-sneaker', 'giay-sandal', 'giay-boots'],
        ],
        
        // PHỤ KIỆN (giữ nguyên)
        'trang-suc-dong-ho' => [
            'display' => 'Trang Sức & Đồng Hồ',
            'subcategories' => ['trang-suc', 'dong-ho'],
        ],
        'tui-that-lung' => [
            'display' => 'Túi & Thắt Lưng',
            'subcategories' => ['tui-balo', 'that-lung'],
        ],
        'mu-kinh' => [
            'display' => 'Mũ & Kính',
            'subcategories' => ['mu', 'kinh', 'phu-kien-nho'],
        ],
    ];

    // BẢNG CHUYỂN ĐỔI DANH MỤC CON (bổ sung đầy đủ)
    private $subcategoryNames = [
        'ao-thun' => 'Áo Thun',
        'ao-so-mi' => 'Áo Sơ Mi',
        'ao-sweater' => 'Áo Sweater',
        'ao-cardigan' => 'Áo Cardigan',
        'ao-hoodie' => 'Áo Hoodie',
        'ao-khoac' => 'Áo Khoác',
        'ao-khoac-ngoai' => 'Áo Khoác Ngoài',
        'ao-khoac-blazer' => 'Áo Blazer',
        'ao-khoac-jean' => 'Áo Khoác Jean',
        'quan-short' => 'Quần Short',
        'quan-tay' => 'Quần Tây',
        'quan-jeans' => 'Quần Jeans',
        'quan-kaki' => 'Quần Kaki',
        'ao-kieu' => 'Áo Kiểu',
        'ao-crop-top' => 'Áo Crop Top',
        'vay' => 'Váy/Đầm',
        'giay-sneaker' => 'Giày Sneaker',
        'giay-sandal' => 'Giày Sandal',
        'giay-boots' => 'Giày Boots',
        'trang-suc' => 'Trang Sức',
        'dong-ho' => 'Đồng Hồ',
        'tui-balo' => 'Túi/Balo',
        'that-lung' => 'Thắt Lưng',
        'mu' => 'Mũ',
        'kinh' => 'Kính',
        'phu-kien-nho' => 'Phụ Kiện Nhỏ'
    ];

    // CÁC HÀM CHUYỂN ĐỔI
    public function getCategoryDisplayName(string  $category): string
    {
        return $this->categoryNames[Str::slug($category)] ?? ucwords(str_replace('-', ' ', $category));
    }

    public function getSubcategoryDisplayName(string $subcategory): string
    {
        return $this->subcategoryNames[Str::slug($subcategory)] ?? ucwords(str_replace('-', ' ', $subcategory));
    }

    public function getCategoryTypeDisplayName(string $type): string
    {
        return $this->categoryTypeMappings[Str::slug($type)]['display'] ?? ucwords(str_replace('-', ' ', $type));
    }

    public function getImpliedParentType(string $subcategorySlug): ?string
    {
        $slug = Str::slug($subcategorySlug);
        
        foreach ($this->categoryTypeMappings as $parentType => $mapping) {
            if (in_array($slug, $mapping['subcategories'])) {
                return $parentType;
            }
        }
        
        return null;
    }

    public function getSubcategorySlugsByType(string $type): ?array
    {
        $slug = Str::slug($type);
        return $this->categoryTypeMappings[$slug]['subcategories'] ?? null;
    }

    // 🆕 HÀM MỚI: Lấy tất cả subcategories
    public function getAllSubcategories(): array
    {
        return $this->subcategoryNames;
    }

    // Các hàm kiểm tra
    public function categoryExists(string $category): bool
    {
        return isset($this->categoryNames[Str::slug($category)]);
    }

    public function typeExists(string $type): bool
    {
        return isset($this->categoryTypeMappings[Str::slug($type)]);
    }

    public function subcategoryExists(string $subcategory): bool
    {
        return isset($this->subcategoryNames[Str::slug($subcategory)]);
    }

    // Các hàm lấy toàn bộ
    public function getAllCategories(): array
    {
        return $this->categoryNames;
    }

    public function getAllTypes(): array
    {
        return array_map(fn($mapping) => $mapping['display'], $this->categoryTypeMappings);
    }
}