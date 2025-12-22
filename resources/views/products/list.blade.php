@extends('app')

@section('content')

@php
    $currentSubcategories = request()->get('subcategories', []);
    $currentSizes = request()->get('sizes', []);
    $currentColors = request()->get('colors', []);
    $currentPrice = request()->get('price');
    $currentSort = request()->get('sort', 'default');
@endphp

<div class="product-list-page">
    <div class="container py-3">
        
        {{-- BREADCRUMBS & TITLE --}}
        <div class="page-header mb-4">
            @if(isset($breadcrumbs) && is_array($breadcrumbs) && count($breadcrumbs) > 0)
                <x-breadcrumbs :breadcrumbs="$breadcrumbs" :title="$pageTitle" />
            @else
                <h1 class="page-title">{{ $pageTitle ?? 'SẢN PHẨM' }}</h1>
            @endif
        </div>

        {{-- HORIZONTAL FILTER BAR --}}
        <div class="horizontal-filter-wrapper mb-4">
            <form method="GET" action="{{ request()->url() }}" id="filterForm">
                <input type="hidden" name="sort" value="{{ $currentSort }}">
                
                <div class="filter-bar">
                    {{-- Subcategory Filter --}}
                    @if(isset($subcategories) && !empty($subcategories))
                        <div class="filter-item">
                            <button 
                                class="filter-dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <i class="bi bi-grid-3x3-gap me-2"></i>
                                <span>DANH MỤC</span>
                            </button>
                            <div class="dropdown-menu filter-dropdown">
                                @foreach($subcategories as $slug => $label)
                                    <div class="filter-option">
                                        <input 
                                            type="checkbox" 
                                            name="subcategories[]" 
                                            value="{{ $slug }}" 
                                            id="subcat-{{ $slug }}"
                                            {{ in_array($slug, $currentSubcategories) ? 'checked' : '' }}
                                        >
                                        <label for="subcat-{{ $slug }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Color Filter --}}
                    @if(isset($colors) && !empty($colors))
                        <div class="filter-item">
                            <button 
                                class="filter-dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <span>MÀU SẮC</span>
                                <i class="bi bi-chevron-down ms-2"></i>
                            </button>
                            <div class="dropdown-menu filter-dropdown">
                                @foreach($colors as $name => $hex)
                                    <div class="filter-option">
                                        <input 
                                            type="checkbox" 
                                            name="colors[]" 
                                            value="{{ $name }}" 
                                            id="color-{{ Str::slug($name) }}"
                                            {{ in_array($name, $currentColors) ? 'checked' : '' }}
                                        >
                                        <label for="color-{{ Str::slug($name) }}">
                                            <span class="color-dot" style="background-color: {{ $hex }};"></span>
                                            {{ $name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Size Filter --}}
                    @if(isset($sizeMapping))
                        <div class="filter-item">
                            <button 
                                class="filter-dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <span>KÍCH CỠ</span>
                                <i class="bi bi-chevron-down ms-2"></i>
                            </button>
                            <div class="dropdown-menu filter-dropdown">
                                @foreach($sizeMapping['clothing'] as $size)
                                    <div class="filter-option">
                                        <input 
                                            type="checkbox" 
                                            name="sizes[]" 
                                            value="{{ $size }}" 
                                            id="size-{{ $size }}"
                                            {{ in_array($size, $currentSizes) ? 'checked' : '' }}
                                        >
                                        <label for="size-{{ $size }}">{{ $size }}</label>
                                    </div>
                                @endforeach

                                @foreach($sizeMapping['shoes'] as $size)
                                    <div class="filter-option">
                                        <input 
                                            type="checkbox" 
                                            name="sizes[]" 
                                            value="{{ $size }}" 
                                            id="size-shoe-{{ $size }}"
                                            {{ in_array($size, $currentSizes) ? 'checked' : '' }}
                                        >
                                        <label for="size-shoe-{{ $size }}">{{ $size }}</label>
                                    </div>
                                @endforeach

                                @foreach($sizeMapping['onesize'] as $size)
                                    <div class="filter-option">
                                        <input 
                                            type="checkbox" 
                                            name="sizes[]" 
                                            value="{{ $size }}" 
                                            id="size-one-{{ $size }}"
                                            {{ in_array($size, $currentSizes) ? 'checked' : '' }}
                                        >
                                        <label for="size-one-{{ $size }}">{{ $size }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    
                    {{-- Price Filter --}}
                    @if(isset($priceRanges) && !empty($priceRanges))
                        <div class="filter-item">
                            <button 
                                class="filter-dropdown-toggle" 
                                type="button" 
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <span>GIÁ</span>
                                <i class="bi bi-chevron-down ms-2"></i>
                            </button>
                            <div class="dropdown-menu filter-dropdown">
                                @foreach($priceRanges as $key => $label)
                                    <div class="filter-option">
                                        <input 
                                            type="radio" 
                                            name="price" 
                                            value="{{ $key }}" 
                                            id="price-{{ $key }}"
                                            {{ $currentPrice == $key ? 'checked' : '' }}
                                        >
                                        <label for="price-{{ $key }}">{{ $label }}</label>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Apply & Clear Buttons --}}
                    <div class="filter-actions ms-auto">
                        <button type="submit" class="btn-apply">
                            <i class="bi bi-check2-circle me-1"></i>
                            ÁP DỤNG
                        </button>
                        
                        @if(!empty($currentSubcategories) || !empty($currentSizes) || !empty($currentColors) || !empty($currentPrice))
                            <a href="{{ request()->url() }}" class="btn-clear">
                                <i class="bi bi-x-circle me-1"></i>
                                XÓA
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- PRODUCTS SECTION --}}
        <div class="products-section">
            {{-- Sort & Count Header --}}
            <div class="products-header">
                <div class="products-count">
                    <strong>{{ count($products) }}</strong> sản phẩm
                </div>
                
                <div class="sort-wrapper">
                    <label>SẮP XẾP:</label>
                    <select name="sort" id="sortSelect" class="sort-select">
                        <option value="default" {{ $currentSort == 'default' ? 'selected' : '' }}>Sự liên quan</option>
                        <option value="featured" {{ $currentSort == 'featured' ? 'selected' : '' }}>Tiêu biểu</option>
                        <option value="newest" {{ $currentSort == 'newest' ? 'selected' : '' }}>Hàng mới về</option>
                        <option value="price_asc" {{ $currentSort == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                        <option value="price_desc" {{ $currentSort == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                        <option value="top_rated" {{ $currentSort == 'top_rated' ? 'selected' : '' }}>Đánh giá cao</option>
                    </select>
                </div>
            </div>

            {{-- Products Grid --}}
            @if(count($products) > 0)
                <div class="products-grid">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            @else
                <div class="no-products">
                    <i class="bi bi-inbox"></i>
                    <h5>KHÔNG TÌM THẤY SẢN PHẨM</h5>
                    <p>Không có sản phẩm nào phù hợp với bộ lọc của bạn</p>
                    <a href="{{ request()->url() }}" class="btn-clear-filters">
                        XÓA BỘ LỌC
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
:root {
    --color-brand-dark: #000000;
    --border-color: #e0e0e0;
    --text-light: #666;
    --bg-light: #f8f9fa;
}

.product-list-page {
    background: #ffffff;
    min-height: 100vh;
    padding-bottom: 60px;
}

.container {
    max-width: 1400px;
    padding-left: 50px;
    padding-right: 50px;
}

/* PAGE HEADER */
.page-header {
    padding: 0;
}

.page-title {
    font-size: 1.6rem;
    font-weight: 700;
    color: var(--color-brand-dark);
    text-transform: uppercase;
    letter-spacing: 1.5px;
    margin: 0;
}

/* HORIZONTAL FILTER BAR */
.horizontal-filter-wrapper {
    background: white;
    border: 1px solid var(--border-color);
    border-radius: 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.06);
}

.filter-bar {
    display: flex;
    align-items: center;
    padding: 0;
    gap: 0;
    flex-wrap: wrap;
}

.filter-item {
    position: relative;
    border-right: 1px solid var(--border-color);
}

.filter-item:last-of-type {
    border-right: none;
}

.filter-dropdown-toggle {
    display: flex;
    align-items: center;
    padding: 15px 24px;
    background: white;
    border: none;
    font-weight: 700;
    font-size: 12px;
    color: var(--color-brand-dark);
    cursor: pointer;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    white-space: nowrap;
}

.filter-dropdown-toggle:hover {
    background: #f8f8f8;
}

.filter-dropdown-toggle i.bi-chevron-down {
    font-size: 10px;
    transition: transform 0.3s ease;
}

.filter-dropdown-toggle[aria-expanded="true"] i.bi-chevron-down {
    transform: rotate(180deg);
}

/* DROPDOWN MENU */
.filter-dropdown {
    min-width: 260px;
    max-height: 350px;
    overflow-y: auto;
    padding: 10px 0;
    border: 1px solid var(--border-color);
    border-radius: 0;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    margin-top: 0 !important;
}

.filter-dropdown::-webkit-scrollbar {
    width: 5px;
}

.filter-dropdown::-webkit-scrollbar-thumb {
    background: var(--color-brand-dark);
    border-radius: 0;
}

.filter-option {
    display: flex;
    align-items: center;
    padding: 9px 18px;
    transition: background 0.2s ease;
}

.filter-option:hover {
    background: #f8f8f8;
}

.filter-option input[type="checkbox"],
.filter-option input[type="radio"] {
    width: 16px;
    height: 16px;
    margin: 0;
    cursor: pointer;
    accent-color: var(--color-brand-dark);
}

.filter-option label {
    margin: 0 0 0 10px;
    cursor: pointer;
    user-select: none;
    font-size: 13px;
    color: #333;
    display: flex;
    align-items: center;
    gap: 8px;
    flex: 1;
}

.color-dot {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2px solid rgba(0,0,0,0.15);
    box-shadow: 0 0 3px rgba(0,0,0,0.1);
}

/* FILTER ACTIONS */
.filter-actions {
    display: flex;
    gap: 10px;
    padding: 10px 18px;
    border-left: 1px solid var(--border-color);
}

.btn-apply,
.btn-clear {
    padding: 10px 20px;
    font-weight: 700;
    font-size: 11px;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    text-align: center;
    text-decoration: none;
    display: flex;
    align-items: center;
    border-radius: 0;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    white-space: nowrap;
}

.btn-apply {
    background: var(--color-brand-dark);
    color: white;
}

.btn-apply:hover {
    background: #333;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

.btn-clear {
    background: white;
    color: var(--color-brand-dark);
    border: 2px solid var(--color-brand-dark);
}

.btn-clear:hover {
    background: var(--color-brand-dark);
    color: white;
}

/* PRODUCTS SECTION */
.products-section {
    background: white;
    border-radius: 0;
    padding: 24px;
}

/* PRODUCTS HEADER */
.products-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
    margin-bottom: 24px;
    border-bottom: 2px solid var(--color-brand-dark);
}

.products-count {
    font-size: 13px;
    color: var(--text-light);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.products-count strong {
    color: var(--color-brand-dark);
    font-size: 22px;
    font-weight: 700;
}

.sort-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
}

.sort-wrapper label {
    margin: 0;
    font-size: 11px;
    color: var(--text-light);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.sort-select {
    padding: 8px 14px;
    border: 2px solid var(--color-brand-dark);
    border-radius: 0;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    background: white;
    color: var(--color-brand-dark);
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.sort-select:focus {
    outline: none;
    background: var(--color-brand-dark);
    color: white;
}

/* PRODUCTS GRID - 4 CỘT */
.products-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
}

/* NO PRODUCTS */
.no-products {
    text-align: center;
    padding: 80px 20px;
    background: #fafafa;
    border-radius: 0;
}

.no-products i {
    font-size: 80px;
    color: #ddd;
    margin-bottom: 20px;
}

.no-products h5 {
    font-weight: 700;
    color: var(--color-brand-dark);
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1.2px;
    font-size: 1.2rem;
}

.no-products p {
    color: var(--text-light);
    margin-bottom: 24px;
    font-size: 14px;
}

.btn-clear-filters {
    display: inline-block;
    padding: 12px 28px;
    background: var(--color-brand-dark);
    color: white;
    text-decoration: none;
    font-weight: 700;
    border-radius: 0;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 12px;
}

.btn-clear-filters:hover {
    background: #333;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
}

/* RESPONSIVE */
@media (max-width: 1400px) {
    .products-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 18px;
    }
}

@media (max-width: 1200px) {
    .container {
        padding-left: 30px;
        padding-right: 30px;
    }
}

@media (max-width: 992px) {
    .filter-bar {
        flex-wrap: wrap;
    }
    
    .filter-item {
        flex: 1 1 auto;
        min-width: 140px;
    }
    
    .filter-actions {
        width: 100%;
        justify-content: center;
        border-left: none;
        border-top: 1px solid var(--border-color);
    }
    
    .products-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 16px;
    }
}

@media (max-width: 768px) {
    .container {
        padding-left: 20px;
        padding-right: 20px;
    }
    
    .page-title {
        font-size: 1.3rem;
    }
    
    .filter-dropdown-toggle {
        padding: 12px 16px;
        font-size: 11px;
    }
    
    .filter-item {
        border-right: none;
        border-bottom: 1px solid var(--border-color);
        width: 100%;
    }
    
    .filter-dropdown {
        min-width: 100%;
    }
    
    .products-header {
        flex-direction: column;
        gap: 16px;
        align-items: stretch;
    }
    
    .sort-wrapper {
        justify-content: space-between;
    }
    
    .products-section {
        padding: 18px;
    }
    
    .products-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
}

@media (max-width: 576px) {
    .btn-apply,
    .btn-clear {
        flex: 1;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sort functionality
    const sortSelect = document.getElementById('sortSelect');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            const form = document.getElementById('filterForm');
            const sortInput = form.querySelector('input[name="sort"]');
            sortInput.value = this.value;
            form.submit();
        });
    }

    // Keep dropdowns open when clicking inside
    document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });
});
</script>
<script src="{{ asset('assets/js/wishlist.js') }}"></script>
@endpush