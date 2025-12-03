<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\ProductRepository;
use App\Services\CategoryService;
use App\Traits\BreadcrumbBuilder;
use App\Helpers\ProductHelper;

class ProductController extends Controller
{
    use BreadcrumbBuilder;

    protected $productRepository;
    protected $categoryService;

    public function __construct(ProductRepository $productRepository, CategoryService $categoryService)
    {
        $this->productRepository = $productRepository;
        $this->categoryService = $categoryService;
    }

    // ==========================================================
    // 🧩 HÀM LẤY DỮ LIỆU CHO BỘ LỌC (Cải tiến)
    // ==========================================================
    private function getFilterData(?string $currentCategory = null)
    {
        $subcategories = $this->getSubcategoriesForFilter($currentCategory);
        $sizeMapping = $this->getSizeMapping();
        $colors = config('color', []);
        
        $priceRanges = [
            '0-200000' => 'Dưới 200.000 VNĐ',
            '200000-500000' => '200.000 - 500.000 VNĐ',
            '500000-1000000' => '500.000 - 1.000.000 VNĐ',
            '1000000-999999999' => 'Trên 1.000.000 VNĐ',
        ];
        
        return compact('subcategories', 'sizeMapping', 'colors', 'priceRanges');
    }

    private function getSubcategoriesForFilter(?string $currentCategory = null)
    {
        $allSubcategories = $this->categoryService->getAllSubcategories();
        
        if ($currentCategory) {
            $menuConfig = config('menu', []);
            $categoryData = $menuConfig[$currentCategory] ?? null;
            
            if ($categoryData && isset($categoryData['children'])) {
                $filtered = [];
                foreach ($categoryData['children'] as $typeData) {
                    if (isset($typeData['children'])) {
                        foreach ($typeData['children'] as $subSlug => $subData) {
                            $filtered[$subSlug] = $subData['label'];
                        }
                    }
                }
                return $filtered;
            }
        }
        
        return $allSubcategories;
    }

    private function getSizeMapping()
    {
        return [
            'clothing' => ['S', 'M', 'L', 'XL', 'XXL'],
            'shoes' => ['36', '37', '38', '39', '40', '41', '42', '43'],
            'onesize' => ['One size'],
            
            'map' => [
                'ao-thun' => 'clothing',
                'ao-so-mi' => 'clothing',
                'ao-sweater' => 'clothing',
                'ao-cardigan' => 'clothing',
                'ao-hoodie' => 'clothing',
                'ao-khoac' => 'clothing',
                'ao-kieu' => 'clothing',
                'ao-crop-top' => 'clothing',
                'ao-khoac-ngoai' => 'clothing',
                'quan-short' => 'clothing',
                'quan-tay' => 'clothing',
                'quan-jeans' => 'clothing',
                'quan-kaki' => 'clothing',
                'vay' => 'clothing',
                'giay-sneaker' => 'shoes',
                'giay-sandal' => 'shoes',
                'giay-boots' => 'shoes',
                'trang-suc' => 'onesize',
                'dong-ho' => 'onesize',
                'tui-balo' => 'onesize',
                'that-lung' => 'onesize',
                'mu' => 'onesize',
                'kinh' => 'onesize',
                'phu-kien-nho' => 'onesize',
            ]
        ];
    }

    // ==========================================================
    // CÁC HÀM XỬ LÝ ROUTE
    // ==========================================================

    public function index($category)
    {
        if ($category === 'new-arrival') {
            return $this->newArrivals();
        } elseif ($category === 'sale') {
            return $this->sales();
        }
        
        abort(404);
    }

    public function newArrivals()
    {
        $products = $this->productRepository->getNewArrivals();
        $breadcrumbs = $this->buildSimpleBreadcrumb('Sản Phẩm Mới'); 
        $pageTitle = 'Sản Phẩm Mới';
        $filters = $this->getFilterData();

        return view('products.list', compact('products', 'pageTitle', 'breadcrumbs'), $filters);
    }

    public function sales()
    {
        $products = $this->productRepository->getSales();
        $breadcrumbs = $this->buildSimpleBreadcrumb('Sản Phẩm Sale'); 
        $pageTitle = 'Sản Phẩm Sale';
        $filters = $this->getFilterData();

        return view('products.list', compact('products', 'pageTitle', 'breadcrumbs'), $filters);
    }

    public function byCategory($category)
    {   
        $categoryDisplay = $this->categoryService->getCategoryDisplayName($category);
        $products = $this->productRepository->byCategory($category);
        $breadcrumbs = $this->buildSimpleBreadcrumb($categoryDisplay);
        $pageTitle = "$categoryDisplay - Tất cả";
        $filters = $this->getFilterData($category);

        return view('products.list', compact('products', 'pageTitle', 'breadcrumbs', 'category'), $filters);
    }

    public function byCategoryType($category, $type)
    {   
        $categoryDisplay = $this->categoryService->getCategoryDisplayName($category);
        $typeDisplay = $this->categoryService->getCategoryTypeDisplayName($type);
        $products = $this->productRepository->byCategoryAndType($category, $type);
        $breadcrumbs = $this->buildCategoryTypeBreadcrumb($categoryDisplay, $type, $category);
        $pageTitle = "$categoryDisplay - $typeDisplay";
        $filters = $this->getFilterData($category);

        return view('products.list', compact('products', 'pageTitle', 'breadcrumbs', 'category'), $filters);
    }

    public function bySubcategory($category, $subcategory)
    {   
        $categoryDisplay = $this->categoryService->getCategoryDisplayName($category);
        $subcategoryDisplay = $this->categoryService->getSubcategoryDisplayName($subcategory);
        $products = $this->productRepository->bySubcategory($category, $subcategory);
        $breadcrumbs = $this->buildSubcategoryBreadcrumb($categoryDisplay, $subcategory, $category);
        $pageTitle = "$categoryDisplay - $subcategoryDisplay";
        $filters = $this->getFilterData($category);

        return view('products.list', compact(
            'products', 'pageTitle', 'breadcrumbs', 'category', 'subcategory'
        ), $filters);
    }

    // ==========================================================
    // 🆕 CHI TIẾT SẢN PHẨM - CÓ SẢN PHẨM TƯƠNG TỰ
    // ==========================================================
    public function show($slug)
    {   
        [$id] = explode('-', $slug, 2);
        $product = $this->productRepository->findOrFail((int)$id);
        
        $correctSlug = "{$product->id}-{$product->slug}";
        if ($slug !== $correctSlug) {
            return redirect()->route('product.detail', ['slug' => $correctSlug], 301);
        }

        $breadcrumbs = $this->buildProductDetailBreadcrumb($product);
        
        // 🆕 LẤY SẢN PHẨM TƯƠNG TỰ (6 SP)
        $relatedProducts = $this->productRepository->getRelatedProducts($product, 6);

        return view('products.detail', compact('product', 'breadcrumbs', 'relatedProducts'));
    }

    // ==========================================================
    // 🆕 LIVE SEARCH - TÌM KIẾM REALTIME
    // ==========================================================
    
    public function liveSearch(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 1) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng nhập từ khóa tìm kiếm'
            ]);
        }
        
        $products = $this->productRepository->search($query, 8);
        
        $results = $products->map(function($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => ProductHelper::getDisplayPrice($product),
                'price_formatted' => ProductHelper::formatPrice(ProductHelper::getDisplayPrice($product)),
                'original_price' => $product->price,
                'original_price_formatted' => ProductHelper::formatPrice($product->price),
                'has_discount' => ProductHelper::hasDiscount($product),
                'image' => ProductHelper::getImageUrl($product),
                'url' => route('product.detail', ['slug' => $product->id . '-' . $product->slug]),
                'category' => $this->categoryService->getCategoryDisplayName($product->category_slug),
                'subcategory' => $this->categoryService->getSubcategoryDisplayName($product->subcategory_slug),
            ];
        });
        
        return response()->json([
            'success' => true,
            'query' => $query,
            'count' => $results->count(),
            'results' => $results,
            'has_more' => $products->count() >= 8,
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        if (strlen($query) < 1) {
            return redirect()->route('home')->with('error', 'Vui lòng nhập từ khóa tìm kiếm');
        }
        
        $products = $this->productRepository->search($query);
        
        $breadcrumbs = [
            ['label' => 'Trang chủ', 'url' => route('home')],
            ['label' => 'Tìm kiếm', 'url' => null],
        ];
        
        $pageTitle = "Kết quả tìm kiếm: \"$query\"";
        $filters = $this->getFilterData();
        
        return view('products.list', compact('products', 'pageTitle', 'breadcrumbs', 'query'), $filters);
    }
}