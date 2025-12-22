@extends('app')

@section('content')

{{-- Breadcrumb --}}
<div class="breadcrumb-container">
    <div class="container py-4" style="padding-left: 42px;">
        @include('components.breadcrumbs')
    </div>
</div>

@php
    use App\Helpers\ProductHelper;

    $imageSrc = ProductHelper::getImageUrl($product);
    $product_colors = ProductHelper::getColors($product);
    $product_sizes = ProductHelper::getSizes($product);
    $rating = $product->rating ?? 4.5;
    $galleryImages = ProductHelper::getGalleryImages($product);
@endphp

{{-- Toast Notification --}}
<div id="successToast" class="toast-notification">
    <i class="bi bi-check-circle-fill me-2"></i>
    <span id="toastMessage">Đã thêm sản phẩm vào giỏ hàng!</span>
</div>

{{-- Main Product Section --}}
<div class="container" style="margin-top: -80px;">
    <div class="product-info-wrapper bg-white p-4 p-lg-5 shadow-sm">
        <div class="row g-4">

            {{-- ================= CỘT TRÁI: HÌNH ẢNH ================= --}}
            <div class="col-md-6">
                <div class="d-flex gap-3">
                    {{-- 1. DANH SÁCH HÌNH NHỎ (THUMBNAILS) --}}
                    <div class="d-flex flex-column gap-2" id="thumbnail-container" style="width: 80px; flex-shrink: 0; max-height: 500px; overflow-y: auto;">
                        @if(!empty($galleryImages))
                            @foreach($galleryImages as $img)
                                <div>
                                    <img
                                        src="{{ $img }}"
                                        class="img-fluid border rounded cursor-pointer gallery-thumb {{ $loop->first ? 'border-primary' : '' }}"
                                        onclick="changeMainImage(this.src, this)"
                                        style="cursor: pointer; width: 100%; aspect-ratio: 1/1; object-fit: cover;"
                                        alt="Thumbnail"
                                    >
                                </div>
                            @endforeach
                        @endif
                    </div>

                    {{-- 2. HÌNH LỚN --}}
                    <div class="product-image-wrapper ratio ratio-1x1">
                        <img
                            src="{{ $imageSrc }}"
                            class="img-fluid shadow-sm product-detail-image"
                            alt="{{ $product->name }}"
                            style="border-radius: 8px; object-fit: cover;"
                        >
                    </div>
                </div>
            </div>

            {{-- ================= CỘT PHẢI: THÔNG TIN ================= --}}
            <div class="col-md-6">
                <h2 class="fw-bold mb-2" style="font-size: 1.75rem;">{{ $product->name }}</h2>

                {{-- Rating --}}
                <div class="mb-2 d-flex align-items-center gap-2">
                    <div class="rating-stars">
                        @for ($i = 1; $i <= 5; $i++)
                            @if($i <= floor($rating))
                                <i class="bi bi-star-fill"></i>
                            @elseif($i - $rating < 1)
                                <i class="bi bi-star-half"></i>
                            @else
                                <i class="bi bi-star"></i>
                            @endif
                        @endfor
                    </div>
                    <span class="rating-number">{{ number_format($rating, 1) }}</span>
                    <span class="rating-count">({{ $product->reviews_count ?? 24 }})</span>
                </div>

                {{-- Price --}}
                <div class="mb-3">
                    <div class="custom-product-price">
                        {!! ProductHelper::getPriceHtml($product) !!}
                    </div>
                </div>

                {{-- Short Description --}}
                @if($product->description)
                    <div class="mb-3">
                        <p class="text-muted" style="line-height: 1.6;">{{ $product->description }}</p>
                    </div>
                @endif

                <input type="hidden" id="selectedColor" name="color" value="">
                <input type="hidden" id="selectedSize" name="size" value="">

                {{-- Color Selection --}}
                @if(!empty($product_colors))
                    <div class="mb-3" id="colorSelectionSection">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="option-label">Màu sắc</h6>
                            <div id="stockDisplay" class="stock-info" style="display: none;">
                                <i class="bi bi-box-seam me-1"></i>
                                <strong id="stockCount">--</strong>
                            </div>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($product_colors as $color)
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="attribute_color"
                                    id="color_{{ $loop->index }}"
                                    value="{{ $color }}"
                                    autocomplete="off"
                                >
                                <label
                                    class="color-circle"
                                    for="color_{{ $loop->index }}"
                                    title="{{ $color }}"
                                    style="background-color: {{ ProductHelper::getColorHex($color) }};"
                                ></label>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>Sản phẩm này đã hết hàng
                    </div>
                @endif

                {{-- Size Selection --}}
                @if(!empty($product_sizes))
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="option-label">Kích thước</h6>
                            <a href="#" class="size-guide-link" data-bs-toggle="modal" data-bs-target="#sizeGuideModal">
                                <i class="bi bi-rulers me-1"></i>Hướng dẫn chọn size
                            </a>
                        </div>
                        <div class="d-flex gap-2 flex-wrap">
                            @foreach($product_sizes as $size)
                                <input
                                    type="radio"
                                    class="btn-check"
                                    name="attribute_size"
                                    id="size_{{ $loop->index }}"
                                    value="{{ $size }}"
                                    autocomplete="off"
                                >
                                <label class="size-box" for="size_{{ $loop->index }}">
                                    {{ $size }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Quantity Selector --}}
                <div class="mb-3">
                    <h6 class="option-label mb-3">Số lượng</h6>
                    <div class="quantity-selector">
                        <button type="button" class="qty-btn" id="decreaseQty">
                            <i class="bi bi-dash"></i>
                        </button>
                        <input type="number" id="quantity" value="1" min="1" max="99" readonly>
                        <button type="button" class="qty-btn" id="increaseQty">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                </div>

                {{-- Action Buttons --}}
                @if(!empty($product_colors))
                    <div class="action-buttons mb-3">
                        <button
                            type="button"
                            id="addToCartBtn"
                            class="btn-add-cart"
                            data-product-id="{{ $product->id }}"
                            disabled
                        >
                            <i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng
                        </button>

                        <button
                            type="button"
                            class="btn-wishlist wishlist-toggle-btn"
                            data-product-id="{{ $product->id }}"
                        >
                            <i class="bi bi-heart"></i>
                        </button>
                    </div>
                @else
                    <button class="btn-add-cart" disabled>
                        Hết hàng
                    </button>
                @endif

                {{-- Info Boxes --}}
                <div class="info-boxes">
                    <div class="info-box">
                        <i class="bi bi-truck"></i>
                        <div>
                            <strong>Miễn phí vận chuyển</strong>
                            <p>Cho đơn hàng trên $100</p>
                        </div>
                    </div>
                    <div class="info-box">
                        <i class="bi bi-arrow-repeat"></i>
                        <div>
                            <strong>Đổi trả trong 30 ngày</strong>
                            <p>Hoàn tiền 100%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✨ PHẦN GỢI Ý SẢN PHẨM TƯƠNG TỰ - MỚI (TRƯỚC TABS) --}}
@if(isset($relatedProducts) && count($relatedProducts) > 0)
<div class="container my-5">
    <div class="related-products-section">
        <h3 class="section-title text-center mb-4">
            Sản Phẩm Tương Tự
        </h3>
        
        @if(count($relatedProducts) <= 4)
            {{-- Ít hơn hoặc bằng 4 sản phẩm: Hiển thị Grid thông thường --}}
            <div class="row g-3">
                @foreach($relatedProducts as $relatedProduct)
                    <div class="col-6 col-md-3">
                        <x-product-card :product="$relatedProduct" />
                    </div>
                @endforeach
            </div>
        @else
            {{-- Nhiều hơn 4 sản phẩm: Dùng Bootstrap Carousel --}}
            <div id="relatedProductsCarousel" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner">
                    @foreach($relatedProducts->chunk(4) as $chunk)
                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                            <div class="row g-3">
                                @foreach($chunk as $relatedProduct)
                                    <div class="col-6 col-md-3">
                                        <x-product-card :product="$relatedProduct" />
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                
                {{-- Navigation Buttons --}}
                <button class="carousel-control-prev" type="button" data-bs-target="#relatedProductsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#relatedProductsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        @endif
    </div>
</div>
@endif

{{-- Tabs Section --}}
<div class="container my-5">
    <div class="product-tabs-section">
        <ul class="nav nav-tabs product-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-description" type="button">Mô tả</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-shipping" type="button">Vận chuyển</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reviews" type="button">Đánh giá ({{ $product->reviews_count ?? 24 }})</button>
            </li>
        </ul>

        <div class="tab-content product-tabs-content">
            <div class="tab-pane fade show active" id="tab-description">
                <div class="tab-inner">
                    <h5 class="mb-3">Chi tiết sản phẩm</h5>
                    <p>{{ $product->description ?? 'Thông tin chi tiết đang cập nhật.' }}</p>
                    @if($product->long_description)
                        <div class="mt-4">
                            <h6>Đặc điểm nổi bật</h6>
                            <p>{!! nl2br(e($product->long_description)) !!}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="tab-pane fade" id="tab-shipping">
                <div class="tab-inner">
                    <h5 class="mb-3">Vận chuyển</h5>
                    <p><strong>Miễn phí vận chuyển</strong> cho đơn hàng trên $100.</p>
                    <p>Thời gian giao hàng: 2-5 ngày làm việc.</p>
                </div>
            </div>

            <div class="tab-pane fade" id="tab-reviews">
                <div class="tab-inner">
                    <div id="reviewsSection">
                        <div class="text-center py-5">
                            <p class="mt-2 text-muted">Chức năng đánh giá đang phát triển...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Size Guide Modal --}}
<div class="modal fade" id="sizeGuideModal" tabindex="-1">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-rulers me-2"></i>Hướng dẫn chọn size</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr><th>Size</th><th>Chiều cao (cm)</th><th>Cân nặng (kg)</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>S</td><td>155-160</td><td>45-50</td></tr>
                            <tr><td>M</td><td>160-165</td><td>50-58</td></tr>
                            <tr><td>L</td><td>165-172</td><td>58-65</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- CSS STYLES --}}
<style>
    :root {
        --primary-color: var(--color-brand, #122C4F);
        --primary-dark: var(--color-brand-dark, #000000);
        --border-color: var(--color-border, #e9ecef);
        --text-light: var(--color-text-light, #6c757d);
        --text-color: var(--color-text, #212529);
        --danger-color: var(--color-danger, #dc3545);
        --success-color: var(--color-success, #198754);
    }

    .toast-notification {
        position: fixed;
        top: 110px;
        right: 20px;
        background: var(--success-color);
        color: white;
        padding: 15px 25px;
        border-radius: 0;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transform: translateX(400px);
        transition: transform 0.3s ease;
        z-index: 9999;
        font-weight: 500;
        display: flex;
        align-items: center;
    }

    .toast-notification.show { transform: translateX(0); }
    .toast-notification.error { background: var(--danger-color); }

    .rating-stars {
        color: var(--text-color);
        font-size: 16px;
        letter-spacing: 2px;
    }

    .rating-number {
        font-weight: 700;
        color: var(--text-color);
        font-size: 15px;
    }

    .rating-count {
        color: var(--text-light);
        font-size: 14px;
    }

    .option-label {
        text-transform: uppercase;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text-color);
        letter-spacing: 0.5px;
        margin: 0;
    }

    .color-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        border: 2px solid var(--border-color);
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-block;
        box-shadow: 0 0 0 1px rgba(0, 0, 0, 0.1) inset;
    }

    .color-circle:hover {
        transform: scale(1.15);
        border-color: var(--primary-color);
    }

    .btn-check:checked+.color-circle {
        border-color: var(--primary-dark) !important;
        border-width: 3px !important;
        transform: scale(1.1);
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.2);
    }

    .size-box {
        padding: 10px 20px;
        border: 2px solid var(--text-color);
        background: white;
        cursor: pointer;
        transition: all 0.2s ease;
        font-weight: 600;
        font-size: 0.95rem;
        min-width: 60px;
        text-align: center;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0;
    }

    .size-box:hover {
        background: var(--primary-dark);
        color: white;
        border-color: var(--primary-dark) !important;
        transform: translateY(-2px);
    }

    .btn-check:checked+.size-box {
        background: var(--primary-dark);
        color: white;
        border-color: var(--primary-dark) !important;
    }

    .size-guide-link {
        color: var(--text-light);
        text-decoration: underline;
        font-size: 14px;
        font-weight: 500;
        transition: color 0.2s;
    }

    .size-guide-link:hover {
        color: var(--primary-dark);
        text-decoration: none;
    }

    .quantity-selector {
        display: inline-flex;
        align-items: center;
        border: 1px solid var(--primary-dark);
        border-radius: 0;
    }

    .qty-btn {
        width: 40px;
        height: 40px;
        border: none;
        background: transparent;
        color: var(--primary-dark);
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .qty-btn:hover { background: #f8f9fa; }

    .quantity-selector input {
        width: 70px;
        height: 40px;
        border: none;
        text-align: center;
        font-weight: 600;
        border-left: 1px solid var(--primary-dark);
        border-right: 1px solid var(--primary-dark);
    }

    .stock-info { font-size: 14px; color: var(--text-light); }
    .stock-available { color: var(--success-color) !important; }
    .stock-unavailable { color: var(--danger-color) !important; }

    .action-buttons {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 12px;
    }

    .btn-add-cart {
        background: var(--primary-dark);
        border: none;
        color: white;
        padding: 15px 30px;
        font-weight: 600;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .btn-add-cart:hover:not(:disabled) {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
    }

    .btn-add-cart:disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .btn-wishlist {
        width: 60px;
        background: white;
        border: 2px solid var(--primary-dark);
        color: var(--primary-dark);
        font-size: 1.3rem;
        cursor: pointer;
        transition: all 0.3s ease;
        border-radius: 0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .btn-wishlist:hover {
        background: var(--primary-dark);
        color: white;
        border-color: var(--primary-dark);
    }

    .btn-wishlist.active {
        background: var(--danger-color);
        color: white;
        border-color: var(--danger-color);
    }

    .info-boxes {
        display: grid;
        gap: 1rem;
        margin-top: 2rem;
    }

    .info-box {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem;
        background: #f8f9fa;
        border-radius: 0;
        border: 1px solid var(--border-color);
    }

    .info-box i {
        font-size: 1.5rem;
        color: var(--primary-dark);
    }

    .info-box strong {
        display: block;
        margin-bottom: 0.25rem;
    }

    .info-box p {
        margin: 0;
        font-size: 0.9rem;
        color: var(--text-light);
    }

    .related-products-section{
        margin-top: 100px;
    }

    /* ✨ CAROUSEL STYLING */
    .related-products-section .carousel-control-prev,
    .related-products-section .carousel-control-next {
        width: 40px;
        height: 40px;
        background: var(--primary-dark);
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
        opacity: 0.8;
    }

    .related-products-section .carousel-control-prev { left: -25px; }
    .related-products-section .carousel-control-next { right: -25px; }

    .related-products-section .carousel-control-prev:hover,
    .related-products-section .carousel-control-next:hover {
        opacity: 1;
    }

    .related-products-section .carousel-control-prev-icon,
    .related-products-section .carousel-control-next-icon {
        width: 20px;
        height: 20px;
    }


    .product-tabs {
        border-bottom: 1px solid var(--border-color);
        padding: 0; /* Bỏ padding để sát mép khung */
        background: #f8f9fa;
        display: flex; /* Đảm bảo sử dụng flexbox */
        width: 100%;
    }

    .product-tabs .nav-item {
        flex: 1; /* ✨ QUAN TRỌNG: Chia đều không gian cho các item */
        text-align: center;
    }

    .product-tabs .nav-link {
        color: var(--text-light);
        font-weight: 600;
        font-size: 15px;
        padding: 18px 10px; /* Giảm padding ngang, tập trung padding dọc */
        border: none;
        border-radius: 0;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
        width: 100%; /* Đảm bảo link chiếm hết chiều ngang của item */
        display: block;
    }

    .product-tabs .nav-link:hover {
        color: var(--primary-dark);
        background: white;
    }

    .product-tabs .nav-link.active {
        color: var(--primary-dark);
        background: white;
        border-bottom-color: var(--primary-dark);
    }

    .product-tabs-content { padding: 32px; }
    .tab-inner { max-width: 900px; }

    .tab-inner h5 {
        font-weight: 700;
        color: var(--primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .related-products-section {
        padding: 3rem 0;
    }

    .related-products-section .section-title {
        font-size: 1.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        position: relative;
        padding-bottom: 1rem;
    }

    .related-products-section .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 3px;
        background: var(--primary-dark);
    }

    .product-image-wrapper { flex-grow: 1; }
    .border-primary {
        border-color: var(--primary-dark) !important;
        border-width: 2px !important;
    }

    @media (max-width: 768px) {
        .action-buttons { grid-template-columns: 1fr; }
        .btn-wishlist { width: 100%; }
        .product-tabs { padding: 0 12px; }
        .product-tabs .nav-link {
            padding: 14px 20px;
            font-size: 14px;
        }
        .product-tabs-content { padding: 20px; }
        
        .related-products-section .carousel-control-prev { left: -15px; }
        .related-products-section .carousel-control-next { right: -15px; }
    }
</style>

@push('scripts')
<script>
window.productImagesByColor = @json(\App\Helpers\ProductHelper::getImagesByColorMap($product));
window.productInventory = @json($product->inventory);
window.isTrackingInventory = @json($product->track_inventory);
window.addToCartUrl = "{{ route('cart.add') }}";
window.csrfToken = document.querySelector('meta[name="csrf-token"]').content;
window.productColorsCount = @json(count($product_colors));
window.PRODUCT_ID = {{ $product->id }};
</script>

{{-- Load các file JS --}}
<script src="{{ asset('assets/js/product-reviews.js') }}"></script>
<script src="{{ asset('assets/js/product-detail.js') }}"></script>

<script src="{{ asset('assets/js/wishlist.js') }}"></script>
@endpush
@endsection