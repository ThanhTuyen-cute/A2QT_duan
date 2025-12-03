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

    // Lấy dữ liệu cần thiết
    $imageSrc = ProductHelper::getImageUrl($product);
    $product_colors = ProductHelper::getColors($product);
    $product_sizes = ProductHelper::getSizes($product);
    $rating = $product->rating ?? 4.5;

    // Lấy danh sách ảnh gallery (Logic mới cho Album bên trái)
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

            {{-- ================= COT TRAI: HÌNH ẢNH (GIỮ GIAO DIỆN MỚI: TRÁI - PHẢI) ================= --}}
            <div class="col-md-6">
                {{-- Parent flex container --}}
                <div class="d-flex gap-3">
                    {{-- 1. DANH SÁCH HÌNH NHỎ (THUMBNAILS) - Đặt bên trái --}}
                    {{-- Đã sửa lại cấu trúc vòng lặp ở đây --}}
                    <div class="d-flex flex-column gap-2" id="thumbnail-container" style="width: 80px; flex-shrink: 0; max-height: 500px; overflow-y: auto;">
                        @if(!empty($galleryImages))
                            @foreach($galleryImages as $img)
                                <div>
                                    {{-- Sử dụng $loop->first để kiểm tra phần tử đầu tiên --}}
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

                    {{-- 2. HÌNH LỚN - Đặt bên phải (ĐÃ XÓA flex-grow-1) --}}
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

            {{-- ================= COT PHAI: THONG TIN (QUAY VỀ GIAO DIỆN CŨ) ================= --}}
            <div class="col-md-6">
                {{-- Product Name --}}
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

                {{-- Price (Giao diện cũ đơn giản) --}}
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

                {{-- Color Selection (Tồn kho nằm ở đây như cũ) --}}
                @if(!empty($product_colors))
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="option-label">Màu sắc</h6>
                            {{-- STOCK INFO Ở ĐÂY --}}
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
            {{-- Description --}}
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

            {{-- Shipping --}}
            <div class="tab-pane fade" id="tab-shipping">
                <div class="tab-inner">
                    <h5 class="mb-3">Vận chuyển</h5>
                    <p><strong>Miễn phí vận chuyển</strong> cho đơn hàng trên $100.</p>
                    <p>Thời gian giao hàng: 2-5 ngày làm việc.</p>
                </div>
            </div>

            {{-- Reviews --}}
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

{{-- CSS STYLES ĐÃ ĐƯỢC FORMAT LẠI --}}
<style>
    :root {
        /* Sử dụng biến từ colors.css */
        --primary-color: var(--color-brand, #122C4F);
        --primary-dark: var(--color-brand-dark, #000000);
        --border-color: var(--color-border, #e9ecef);
        --text-light: var(--color-text-light, #6c757d);
        --text-color: var(--color-text, #212529);
        --danger-color: var(--color-danger, #dc3545);
        --success-color: var(--color-success, #198754);
    }

    /* Toast */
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

    .toast-notification.show {
        transform: translateX(0);
    }

    .toast-notification.error {
        background: var(--danger-color);
    }

    /* Rating */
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

    /* Options Label */
    .option-label {
        text-transform: uppercase;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text-color);
        letter-spacing: 0.5px;
        margin: 0;
    }

    /* Color Circles */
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

    /* Chỉnh lại logic active cho input radio + label */
    .btn-check:checked+.color-circle {
        border-color: var(--primary-dark) !important;
        border-width: 3px !important;
        transform: scale(1.1);
        box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.2);
    }

    /* Size Boxes */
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

    /* Size Guide Link */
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

    /* Quantity Selector */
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

    .qty-btn:hover {
        background: #f8f9fa;
    }

    .quantity-selector input {
        width: 70px;
        height: 40px;
        border: none;
        text-align: center;
        font-weight: 600;
        border-left: 1px solid var(--primary-dark);
        border-right: 1px solid var(--primary-dark);
    }

    /* Stock Info */
    .stock-info {
        font-size: 14px;
        color: var(--text-light);
    }

    .stock-available {
        color: var(--success-color) !important;
    }

    .stock-unavailable {
        color: var(--danger-color) !important;
    }

    /* Action Buttons */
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

    /* Info Boxes */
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

    /* Product Tabs */
    .product-tabs-section {
        background: white;
        border-radius: 0;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        border: 1px solid var(--border-color);
    }

    .product-tabs {
        border-bottom: 1px solid var(--border-color);
        padding: 0 24px;
        background: #f8f9fa;
    }

    .product-tabs .nav-link {
        color: var(--text-light);
        font-weight: 600;
        font-size: 15px;
        padding: 18px 32px;
        border: none;
        border-radius: 0;
        border-bottom: 3px solid transparent;
        transition: all 0.3s ease;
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

    .product-tabs-content {
        padding: 32px;
    }

    .tab-inner {
        max-width: 900px;
    }

    .tab-inner h5 {
        font-weight: 700;
        color: var(--primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Product Image Fix */
    .product-image-wrapper {
        /* Thay thế cho class flex-grow-1 đã bị xóa khỏi HTML */
        flex-grow: 1; 
    }

    /* Responsive */
    @media (max-width: 768px) {
        .action-buttons {
            grid-template-columns: 1fr;
        }

        .btn-wishlist {
            width: 100%;
        }

        .product-tabs {
            padding: 0 12px;
        }

        .product-tabs .nav-link {
            padding: 14px 20px;
            font-size: 14px;
        }

        .product-tabs-content {
            padding: 20px;
        }
    }

    /* Thumbnails Active State */
    .border-primary {
        border-color: var(--primary-dark) !important;
        border-width: 2px !important;
    }
</style>

{{-- JAVASCRIPT LOGIC (GIỮ NGUYÊN NHƯ CŨ) --}}
@push('scripts')
<script>
    // ==========================================
    // 1. CẤU HÌNH & DỮ LIỆU TỪ SERVER
    // ==========================================
    const productImagesByColor = @json(\App\Helpers\ProductHelper::getImagesByColorMap($product));
    const productInventory = @json($product->inventory);
    const isTrackingInventory = @json($product->track_inventory);

    // Đảm bảo bạn có route tên là 'cart.add'. Nếu tên khác, hãy sửa lại dòng này.
    const addToCartUrl = "{{ route('cart.add') }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    // ==========================================
    // 2. LOGIC GIAO DIỆN (UI)
    // ==========================================

    // Thay đổi hình chính khi click thumb
    function changeMainImage(src, thumbnailElement) {
        const mainImg = document.querySelector('.product-detail-image');
        if (mainImg) mainImg.src = src;

        document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('border-primary'));
        if (thumbnailElement) thumbnailElement.classList.add('border-primary');
    }

    // Xử lý khi chọn màu
    function onColorSelect(colorName) {
        document.getElementById('selectedColor').value = colorName;

        // A. Đổi hình ảnh theo màu
        if (productImagesByColor && productImagesByColor[colorName] && productImagesByColor[colorName].length > 0) {
            const newImages = productImagesByColor[colorName];
            const mainImg = document.querySelector('.product-detail-image');
            if (mainImg) mainImg.src = newImages[0];

            // Render lại list thumbnail
            const galleryContainer = document.getElementById('thumbnail-container');
            if (galleryContainer) {
                galleryContainer.innerHTML = '';
                newImages.forEach((imgSrc, index) => {
                    const wrapperDiv = document.createElement('div');
                    const imgTag = document.createElement('img');
                    imgTag.src = imgSrc;
                    imgTag.className = `img-fluid border rounded cursor-pointer gallery-thumb ${index === 0 ? 'border-primary' : ''}`;
                    imgTag.style.cssText = 'cursor: pointer; width: 100%; aspect-ratio: 1/1; object-fit: cover;';
                    imgTag.onclick = function() { changeMainImage(imgSrc, this); };
                    wrapperDiv.appendChild(imgTag);
                    galleryContainer.appendChild(wrapperDiv);
                });
            }
        }

        checkInventoryAndButtons();
    }

    // Kiểm tra tồn kho & Bật/Tắt nút mua
    function checkInventoryAndButtons() {
        const colorInput = document.querySelector('input[name="attribute_color"]:checked');
        const sizeInput = document.querySelector('input[name="attribute_size"]:checked');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const stockDisplay = document.getElementById('stockDisplay');
        const stockCount = document.getElementById('stockCount');
        const qtyInput = document.getElementById('quantity');

        // Reset trạng thái nút
        addToCartBtn.disabled = true;
        addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Chọn Màu & Size';
        addToCartBtn.classList.remove('btn-danger');

        if (colorInput && sizeInput) {
            const color = colorInput.value;
            const size = sizeInput.value;

            // Cập nhật input hidden để gửi form (nếu dùng form submit thường)
            document.getElementById('selectedColor').value = color;
            document.getElementById('selectedSize').value = size;

            const key = `${color}-${size}`;

            if (isTrackingInventory) {
                let stock = 0;
                // Fix lỗi parse JSON inventory nếu cần (tương tự như lỗi array_sum trước đó)
                let inventoryData = productInventory;
                if (typeof inventoryData === 'string') {
                    try { inventoryData = JSON.parse(inventoryData); } catch(e) {}
                }

                if (inventoryData && inventoryData[key] !== undefined) {
                    stock = parseInt(inventoryData[key]);
                }

                // Hiển thị tồn kho
                stockDisplay.style.display = 'block';

                if (stock > 0) {
                    // CÒN HÀNG
                    stockCount.textContent = stock + ' sản phẩm có sẵn';
                    stockCount.className = 'text-success fw-bold ms-2';

                    addToCartBtn.disabled = false;
                    addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng';

                    qtyInput.max = stock;
                    if(parseInt(qtyInput.value) > stock) qtyInput.value = stock;
                    if(parseInt(qtyInput.value) < 1) qtyInput.value = 1;

                } else {
                    // HẾT HÀNG
                    stockCount.textContent = 'Hết hàng';
                    stockCount.className = 'text-danger fw-bold ms-2';

                    addToCartBtn.textContent = 'Hết hàng';
                    addToCartBtn.classList.add('btn-danger');
                    qtyInput.value = 0;
                }
            } else {
                // KHÔNG TRACK KHO -> Luôn cho mua
                addToCartBtn.disabled = false;
                addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng';
                stockDisplay.style.display = 'none';
            }
        }
    }

    // Hiển thị Toast thông báo
    function showToast(message, type = 'success') {
        const toast = document.getElementById('successToast');
        const toastMessage = document.getElementById('toastMessage');

        if(toast && toastMessage) {
            toastMessage.textContent = message;
            toast.classList.remove('error');
            if(type === 'error') toast.classList.add('error');

            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        } else {
            alert(message);
        }
    }

    // ==========================================
    // 3. KHỞI TẠO EVENT LISTENERS
    // ==========================================
    document.addEventListener('DOMContentLoaded', function() {

        // 1. Sự kiện chọn Màu
        const colorInputs = document.querySelectorAll('input[name="attribute_color"]');
        colorInputs.forEach(input => {
            input.addEventListener('change', function() {
                onColorSelect(this.value);
            });
        });

        // 2. Sự kiện chọn Size
        const sizeInputs = document.querySelectorAll('input[name="attribute_size"]');
        sizeInputs.forEach(input => {
            input.addEventListener('change', function() {
                document.getElementById('selectedSize').value = this.value;
                checkInventoryAndButtons();
            });
        });

        // 3. Tăng giảm số lượng
        const qtyInput = document.getElementById('quantity');
        document.getElementById('increaseQty').addEventListener('click', function() {
            let val = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.max) || 99;
            if(val < max) qtyInput.value = val + 1;
        });
        document.getElementById('decreaseQty').addEventListener('click', function() {
            let val = parseInt(qtyInput.value);
            if(val > 1) qtyInput.value = val - 1;
        });

        // 4. ✨ SỰ KIỆN QUAN TRỌNG NHẤT: CLICK NÚT THÊM GIỎ HÀNG ✨
        const btnAddToCart = document.getElementById('addToCartBtn');
        if(btnAddToCart){
            btnAddToCart.addEventListener('click', function(e) {
                e.preventDefault();

                // Kiểm tra lại lần cuối
                if(this.disabled) return;

                const productId = this.dataset.productId;
                const color = document.getElementById('selectedColor').value;
                const size = document.getElementById('selectedSize').value;
                const quantity = parseInt(qtyInput.value);

                if (!color || !size) {
                    showToast('Vui lòng chọn Màu và Size!', 'error');
                    return;
                }

                // Hiệu ứng loading
                const originalText = this.innerHTML;
                this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
                this.disabled = true;

                // Gửi Ajax Request
                fetch(addToCartUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        product_id: productId,
                        color: color,
                        size: size,
                        quantity: quantity
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || 'Đã thêm vào giỏ hàng!');
                        // Cập nhật số lượng giỏ hàng trên header nếu có hàm này
                        if (typeof updateCartCount === 'function') {
                            updateCartCount(data.cart_count);
                        }
                    } else {
                        showToast(data.message || 'Có lỗi xảy ra', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Lỗi kết nối server', 'error');
                })
                .finally(() => {
                    // Trả lại trạng thái nút
                    this.innerHTML = originalText;
                    this.disabled = false;
                });
            });
        }
    });
</script>
@endpush

@endsection