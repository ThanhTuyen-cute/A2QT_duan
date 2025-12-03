{{-- =============================== --}}
{{-- 🧩 COMPONENT: PRODUCT CARD (thẻ sản phẩm) - With Rating --}}
{{-- =============================== --}}

@php
    use App\Helpers\ProductHelper;
    
    $product_url = route('product.detail', ['slug' => $product->id . '-' . $product->slug]);
    $imageSrc = ProductHelper::getImageUrl($product);
    $product_colors = ProductHelper::getColors($product);
    
    // ⭐ LẤY RATING TỪ FIELD CÓ SẴN HOẶC TÍNH TỪ DB
    $avgRating = $product->rating ?? 0;
    $reviewCount = $product->reviews_count ?? 0;
@endphp

<div class="card product-card h-100" style="border: none; border-radius: 0; overflow: hidden;">

    {{-- HÌNH ẢNH SẢN PHẨM --}}
    <div class="position-relative overflow-hidden product-image-wrapper">
        <a href="{{ $product_url }}" aria-label="Xem chi tiết sản phẩm {{ $product->name }}">
            <img 
                src="{{ $imageSrc }}" 
                class="card-img-top main-product-image"
                alt="{{ $product->name }}"
                loading="lazy"
                style="border-radius: 0; width: 100%; height: 380px; object-fit: cover;"
            >
        </a>

        <div class="position-absolute top-0 start-0 p-2 d-flex gap-2 flex-column" style="z-index: 2;">
            @if($product->is_sale)
                <div class="sale-badge">SALE</div>
            @endif
            
            @if($product->is_new_arrival)
                <div class="new-badge">MỚI RA</div>
            @endif
        </div>

        {{-- ❤️ NÚT YÊU THÍCH --}}
        <button 
            class="btn btn-link p-0 wishlist-btn-overlay" 
            data-product-id="{{ $product->id }}"
            aria-label="Thêm vào yêu thích"
            title="Yêu thích"
        >
            <i class="bi bi-heart"></i> 
        </button>
    </div>

    {{-- THÔNG TIN SẢN PHẨM --}}
    <div class="card-body d-flex flex-column p-3" style="gap: 8px;">

        {{-- BRAND Label --}}
        <div class="brand-label">A2QT</div>

        {{-- TÊN SẢN PHẨM - Size lớn hơn --}}
        <a href="{{ $product_url }}" class="text-decoration-none">
            <h6 class="card-title text-dark mb-0 product-name" 
                style="
                    display: -webkit-box;
                    -webkit-line-clamp: 2;
                    -webkit-box-orient: vertical;
                    overflow: hidden;
                    font-size: 1.22rem;
                    font-weight: 500;
                    line-height: 1.3;
                    min-height: 1.3rem;
                " 
                title="{{ $product->name }}">
                {{ $product->name }}
            </h6>
        </a>

        {{-- 🎨 MÀU SẮC - Size lớn hơn --}}
        @if(!empty($product_colors))
            <div class="product-colors-row">
                <div class="d-flex gap-1 align-items-center">
                    @foreach(array_slice($product_colors, 0, 3) as $color)
                        <span 
                            class="color-dot-medium"
                            style="background-color: {{ ProductHelper::getColorHex($color) }};"
                            title="{{ $color }}"
                        ></span>
                    @endforeach
                </div>
            </div>
        @endif

       

        {{-- 💰 GIÁ SẢN PHẨM - Chỉ mt-auto khi có rating --}}
        <div class="product-price-container {{ $avgRating > 0 ? 'mt-auto' : '' }}">
            {!! ProductHelper::getPriceHtml($product) !!}
        </div>

         {{-- ⭐ RATING - Hiển thị nếu có rating --}}
        @if($avgRating > 0)
            <div class="product-rating">
                <i class="bi bi-star-fill"></i>
                <strong>{{ number_format($avgRating, 1) }}</strong>
                @if($reviewCount > 0)
                    <span>({{ $reviewCount }})</span>
                @endif
            </div>
        @endif
    </div>
</div>

<style>
/* ===================================== */
/* === PRODUCT CARD - UPDATED DESIGN === */
/* ===================================== */
.product-card {
    background: #fff;
    transition: all 0.3s ease;
    position: relative;
}

.product-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

.product-card:hover .main-product-image {
    transform: scale(1.03);
}

/* ===================================== */
/* === IMAGE SECTION === */
/* ===================================== */
.product-image-wrapper {
    position: relative;
}

.main-product-image {
    transition: transform 0.4s ease;
    display: block;
}

/* ===================================== */
/* === SALE BADGE === */
/* ===================================== */
.sale-badge {
    position: absolute;
    top: 15px;
    left: 15px;
    background: var(--color-brand-dark, #000000);
    color: #ffffff;
    padding: 6px 16px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1px;
    z-index: 2;
    text-transform: uppercase;
}

/* ===================================== */
/* === WISHLIST BUTTON === */
/* ===================================== */
.wishlist-btn-overlay {
    position: absolute;
    top: 15px;
    right: 15px;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.9);
    border: none;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    z-index: 3;
    opacity: 0;
}

.product-card:hover .wishlist-btn-overlay {
    opacity: 1;
}

.wishlist-btn-overlay i {
    font-size: 18px;
    color: var(--color-brand-dark, #000000);
    transition: all 0.3s ease;
}

.wishlist-btn-overlay:hover {
    background: var(--color-brand-dark, #000000);
    transform: scale(1.1);
}

.wishlist-btn-overlay:hover i {
    color: #ffffff;
}

.wishlist-btn-overlay.active {
    background: var(--color-brand-dark, #000000);
    opacity: 1;
}

.wishlist-btn-overlay.active i {
    color: #ffffff;
}

.wishlist-btn-overlay.active i::before {
    content: "\f415"; /* bi-heart-fill */
}

/* ===================================== */
/* === CARD BODY === */
/* ===================================== */
.product-card .card-body {
    min-height: 180px;
    background: #fff;
    border: 1.5px solid;
    border-color: var(--color-border);
}

/* ===================================== */
/* === BRAND LABEL === */
/* ===================================== */
.brand-label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #999;
    text-transform: uppercase;
    letter-spacing: 1px;
}

/* ===================================== */
/* === PRODUCT NAME === */
/* ===================================== */
.product-name {
    color: var(--color-brand-dark, #000000) !important;
}

.product-name:hover {
    color: #555 !important;
}

/* ===================================== */
/* === COLOR DOTS - MEDIUM SIZE === */
/* ===================================== */
.product-colors-row {
    margin: 2px 0;
}

.color-dot-medium {
    width: 19px;
    height: 19px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.15);
    display: inline-block;
    box-shadow: 0 0 0 1px rgba(255,255,255,0.5) inset;
}

/* ===================================== */
/* === RATING - NEW SECTION === */
/* ===================================== */
.product-rating {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 0.85rem;
    margin: 2px 0;
}

.product-rating i {
    color: #000;
    font-size: 0.9rem;
}

.product-rating strong {
    color: #000;
    font-weight: 600;
}

.product-rating span {
    color: #666;
    font-size: 0.8rem;
}
/* ===================================== */
/* === SALE & NEW BADGES === */
/* ===================================== */
.sale-badge,
.new-badge {
    background: var(--color-brand-dark, #000000);
    color: #ffffff;
    padding: 6px 16px;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ===================================== */
/* === PRICE STYLING === */
/* ===================================== */
.product-price-container {
    font-size: 1rem;
    font-weight: 700;
    color: var(--color-brand-dark, #000000);
    margin-top: 4px;
}

/* Giá gốc bị gạch */
.product-price-container .text-decoration-line-through {
    font-size: 0.85rem;
    color: #999;
    font-weight: 400;
    margin-right: 8px;
}

/* Giá sale màu đỏ */
.product-price-container .text-danger {
    color: var(--color-danger, #dc3545) !important;
    font-weight: 700;
}

/* ===================================== */
/* === RESPONSIVE === */
/* ===================================== */
@media (max-width: 992px) {
    .product-card .main-product-image {
        height: 300px !important;
    }
    
    .wishlist-btn-overlay {
        opacity: 1; /* Always show on mobile */
    }
}

@media (max-width: 576px) {
    .product-card .main-product-image {
        height: 280px !important;
    }
    
    .sale-badge {
        padding: 5px 12px;
        font-size: 0.7rem;
    }
    
    .wishlist-btn-overlay {
        width: 36px;
        height: 36px;
    }
    
    .wishlist-btn-overlay i {
        font-size: 16px;
    }
}
</style>

{{-- Script xử lý wishlist --}}
@once
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý nút wishlist - Sẽ được handle bởi wishlist.js
    console.log('Product card wishlist loaded');
});
</script>
@endpush
@endonce