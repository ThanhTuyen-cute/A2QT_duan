<?php

namespace App\Traits;

trait BreadcrumbBuilder
{
    /**
     * Khởi tạo mảng Breadcrumbs cơ sở với liên kết "Trang chủ"
     * @return array
     */
    protected function initBreadcrumbs(): array
    {
        // Sử dụng route('home') để đảm bảo đường dẫn linh hoạt
        return [
            'Trang chủ' => '/', 
        ];
    }
    
    /**
     * Tạo breadcrumb đơn giản (Sản Phẩm Sale, Sản Phẩm Mới, Category)
     */
    protected function buildSimpleBreadcrumb(string $title): array
    {
        $breadcrumbs = $this->initBreadcrumbs(); // Bắt đầu bằng Trang chủ

        // Thêm mục hiện tại (không link, vì đây là trang cuối cùng)
        $breadcrumbs[$title] = null; 
        
        return $breadcrumbs;
    }

    /**
     * Tạo breadcrumb cho Category Type (ví dụ: Nam > Áo)
     */
    protected function buildCategoryTypeBreadcrumb(string $categoryDisplay, string $type, string $category): array
    {
        $typeDisplay = $this->categoryService->getCategoryTypeDisplayName($type);
        
        $breadcrumbs = $this->initBreadcrumbs(); // Bắt đầu bằng Trang chủ

        $breadcrumbs[$categoryDisplay] = route('products.all-category', ['category' => $category]);
        $breadcrumbs[$typeDisplay] = null; // Mục cuối cùng không link
        
        return $breadcrumbs;
    }

    /**
     * Tạo breadcrumb cho Subcategory (ví dụ: Nam > Áo > Áo Thun)
     */
    protected function buildSubcategoryBreadcrumb(string $categoryDisplay, string $subcategory, string $category): array
    {
        $subcategoryDisplay = $this->categoryService->getSubcategoryDisplayName($subcategory);
        $parentType = $this->categoryService->getImpliedParentType($subcategory);
        
        $breadcrumbs = $this->initBreadcrumbs(); // Bắt đầu bằng Trang chủ

        $breadcrumbs[$categoryDisplay] = route('products.all-category', ['category' => $category]);

        if ($parentType) {
            $parentTypeDisplay = $this->categoryService->getCategoryTypeDisplayName($parentType);
            $breadcrumbs[$parentTypeDisplay] = route('products.main-category', 
                ['category' => $category, 'type' => $parentType]);
        }
        

        $breadcrumbs[$subcategoryDisplay] = null; // Mục cuối cùng không link

        return $breadcrumbs;
    }

    /**
     * Tạo breadcrumb cho trang Chi tiết Sản phẩm (ví dụ: Nam > Áo > Áo Thun > Áo Thun Basic Nam Mới)
     * @param object $product Đối tượng Product (có chứa category_slug và subcategory_slug)
     * @return array
     */
    protected function buildProductDetailBreadcrumb(object $product): array
    {
        // 1. Lấy thông tin slug từ sản phẩm
        $category = $product->category_slug;
        $subcategory = $product->subcategory_slug;
        $productTitle = $product->name;
        
        // 2. Lấy tên hiển thị cho Category (ví dụ: Nam)
        $categoryDisplay = $this->categoryService->getCategoryDisplayName($category);

        // 3. Khởi tạo Breadcrumbs: Trang chủ / Category
        $breadcrumbs = $this->initBreadcrumbs();
        $breadcrumbs[$categoryDisplay] = route('products.all-category', ['category' => $category]);

        // 4. Nếu có Subcategory, thêm Type và Subcategory
        if ($subcategory) {
            // Lấy Type cha (ví dụ: Ao)
            $parentType = $this->categoryService->getImpliedParentType($subcategory); 
            
            // Lấy tên hiển thị Subcategory (ví dụ: Áo Thun)
            $subcategoryDisplay = $this->categoryService->getSubcategoryDisplayName($subcategory);

            if ($parentType) {
                // Thêm Type cha (ví dụ: Áo)
                $parentTypeDisplay = $this->categoryService->getCategoryTypeDisplayName($parentType);
                $breadcrumbs[$parentTypeDisplay] = route('products.main-category', 
                    ['category' => $category, 'type' => $parentType]);

                // Thêm Subcategory (ví dụ: Áo Thun)
                // Link của Subcategory sẽ trỏ về trang danh sách Subcategory
                $breadcrumbs[$subcategoryDisplay] = route('products.subcategory', 
                    ['category' => $category, 'subcategory' => $subcategory]);
            }
        }

        // 5. Thêm tên Sản phẩm (mục cuối cùng, không có link)
        $breadcrumbs[$productTitle] = null; 

        return $breadcrumbs;
    }
}
