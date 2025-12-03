@extends('app')

@section('content')

{{-- BẮT ĐẦU ĐOẠN CODE MỚI --}}
@php
    use App\Helpers\ProductHelper;
    
    // CẤU HÌNH TÀI KHOẢN NHẬN TIỀN (Sửa thông tin của bạn tại đây)
    $bankInfo = [
        'id' => 'TPBank',           // Tên ngân hàng (MB, VCB, ACB, BIDV,...)
        'account' => '00005516737',  // Số tài khoản của bạn
        'name' => 'A2QT SHOP',   // Tên chủ tài khoản không dấu
        'template' => 'compact'    // Kiểu dáng mã QR
    ];
@endphp


{{-- KẾT THÚC ĐOẠN CODE MỚI --}}

{{-- Hero Section giống Profile --}}
<div class="checkout-hero">
    <div class="container">
        <div class="checkout-hero-content">
            <div class="checkout-hero-icon">
                <i class="bi bi-credit-card-2-front-fill"></i>
            </div>
            <div class="checkout-hero-info">
                <h1>Thanh Toán</h1>
                <p>Hoàn tất đơn hàng của bạn</p>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="checkout-main">
    <div class="container">
        <div class="row g-4">
            
            {{-- Form thông tin khách hàng --}}
            <div class="col-lg-7">
                <div class="checkout-content-card">
                    <div class="checkout-card-header">
                        <div>
                            <h3>Thông Tin Giao Hàng</h3>
                            <p class="text-muted mb-0">Vui lòng nhập đầy đủ thông tin để nhận hàng</p>
                        </div>
                    </div>
                    
                    <div class="checkout-card-body">
                        <form id="checkoutForm" novalidate>
                            @csrf
                            
                            {{-- Row 1: Họ tên + Email --}}
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="checkout-form-group">
                                        <label class="checkout-label">
                                            <i class="bi bi-person-fill"></i>
                                            Họ và tên <span class="text-danger">*</span>
                                        </label>
                                        <div class="checkout-input-wrapper">
                                            <input 
                                                type="text" 
                                                class="checkout-input" 
                                                id="customer_name" 
                                                name="customer_name"
                                                autocomplete="name"
                                                value="{{ old('customer_name', $user->name) }}"
                                                pattern="^[a-zA-ZÀ-ỹ\s]{3,100}$"
                                                placeholder="VD: Nguyễn Văn A"
                                                required
                                            >
                                            <div class="invalid-feedback">
                                                Họ tên phải có ít nhất 3 ký tự
                                            </div>
                                            <div class="valid-feedback">
                                                <i class="bi bi-check-circle-fill"></i> Hợp lệ
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="checkout-form-group">
                                        <label class="checkout-label">
                                            <i class="bi bi-envelope-fill"></i>
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <div class="checkout-input-wrapper">
                                            <input 
                                                type="email" 
                                                class="checkout-input" 
                                                id="customer_email" 
                                                name="customer_email"
                                                autocomplete="email"
                                                value="{{ old('customer_email', $user->email) }}"
                                                placeholder="example@email.com"
                                                required
                                            >
                                            <div class="invalid-feedback">
                                                Email không đúng định dạng
                                            </div>
                                            <div class="valid-feedback">
                                                <i class="bi bi-check-circle-fill"></i> Hợp lệ
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Row 2: Số điện thoại --}}
                            <div class="checkout-form-group">
                                <label class="checkout-label">
                                    <i class="bi bi-phone-fill"></i>
                                    Số điện thoại <span class="text-danger">*</span>
                                </label>
                                <div class="checkout-input-wrapper">
                                    <input 
                                        type="tel" 
                                        class="checkout-input" 
                                        id="customer_phone" 
                                        name="customer_phone"
                                        autocomplete="tel"
                                        placeholder="VD: 0912345678"
                                        pattern="^0[35789][0-9]{8}$"
                                        maxlength="10"
                                        required
                                    >
                                    <small class="checkout-help-text">
                                        <i class="bi bi-info-circle"></i> Nhập 10 số, bắt đầu bằng 03, 05, 07, 08 hoặc 09
                                    </small>
                                    <div class="invalid-feedback">
                                        Số điện thoại không hợp lệ
                                    </div>
                                    <div class="valid-feedback">
                                        <i class="bi bi-check-circle-fill"></i> Hợp lệ
                                    </div>
                                </div>
                            </div>

                            {{-- Row 3: Địa chỉ giao hàng --}}
                            <div class="checkout-form-group">
                                <label class="checkout-label">
                                    <i class="bi bi-geo-alt-fill"></i>
                                    Địa chỉ giao hàng <span class="text-danger">*</span>
                                </label>
                                <div class="checkout-input-wrapper">
                                    <textarea 
                                        class="checkout-textarea" 
                                        id="customer_address" 
                                        name="customer_address"
                                        rows="2"
                                        autocomplete="street-address"
                                        placeholder="VD: 123 Nguyễn Huệ, Phường 10, Quận 1, TP. Hồ Chí Minh"
                                        minlength="15"
                                        maxlength="500"
                                        required
                                    >{{ old('customer_address') }}</textarea>
                                    
                                    <small class="checkout-help-text">
                                        <i class="bi bi-info-circle"></i> Nhập đầy đủ: Số nhà, Tên đường, Phường/Xã, Quận/Huyện, Tỉnh/Thành phố
                                    </small>
                                    
                                    <div class="invalid-feedback">
                                        Vui lòng nhập địa chỉ đầy đủ (tối thiểu 15 ký tự)
                                    </div>
                                    
                                    <div class="valid-feedback">
                                        <i class="bi bi-check-circle-fill"></i> Hợp lệ
                                    </div>
                                </div>
                            </div>

                            {{-- Hidden payment method --}}
                            
                            {{-- Input lưu phương thức thanh toán --}}
<input type="hidden" name="payment_method" id="payment_method_input" value="cod">

{{-- Payment info --}}
<div class="checkout-payment-box">
    <h5 class="mb-3">Phương thức thanh toán</h5>
    
    <div class="payment-option mb-3">
        <div class="form-check custom-radio-payment">
            <input class="form-check-input" type="radio" name="payment_method_radio" id="payment_cod" value="cod" checked>
            <label class="form-check-label w-100" for="payment_cod">
                <div class="payment-method-row">
                    <i class="bi bi-cash-coin text-primary"></i>
                    <div>
                        <strong>Thanh toán khi nhận hàng (COD)</strong>
                        <p class="mb-0 text-muted small">Thanh toán bằng tiền mặt khi shipper giao hàng</p>
                    </div>
                </div>
            </label>
        </div>
    </div>

    <div class="payment-option">
        <div class="form-check custom-radio-payment">
            <input class="form-check-input" type="radio" name="payment_method_radio" id="payment_banking" value="banking">
            <label class="form-check-label w-100" for="payment_banking">
                <div class="payment-method-row">
                    <i class="bi bi-qr-code-scan text-primary"></i>
                    <div>
                        <strong>Chuyển khoản ngân hàng (VietQR)</strong>
                        <p class="mb-0 text-muted small">Quét mã QR để thanh toán nhanh chóng</p>
                    </div>
                </div>
            </label>
        </div>

        <div id="vietqr_area" class="mt-3 p-3 bg-white border rounded text-center" style="display: none;">
            <p class="small text-muted mb-2">Vui lòng quét mã bên dưới để thanh toán:</p>
            
            {{-- Ảnh QR Code được tạo tự động --}}
            <img 
                id="vietqr_image"
                src="" 
                alt="Mã QR chuyển khoản"
                class="img-fluid mb-2"
                style="max-width: 250px; border: 1px solid #ddd; border-radius: 8px;"
            >
            
            <div class="bank-info-text small text-start bg-light p-2 rounded">
                <div><strong>Ngân hàng:</strong> {{ $bankInfo['id'] }}</div>
                <div><strong>STK:</strong> {{ $bankInfo['account'] }}</div>
                <div><strong>Chủ TK:</strong> {{ $bankInfo['name'] }}</div>
                <div><strong>Số tiền:</strong> <span class="text-danger fw-bold">{{ ProductHelper::formatPrice($total) }}</span></div>
                <div><strong>Nội dung:</strong> <span id="qr_content">THANHTOAN DONHANG</span></div>
            </div>
            
            <div class="alert alert-warning small mt-2 mb-0">
                <i class="bi bi-info-circle"></i> Sau khi chuyển khoản, vui lòng bấm nút <b>"Đặt hàng"</b>.
            </div>
        </div>
    </div>
</div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Tóm tắt đơn hàng --}}
            <div class="col-lg-5">
                <div class="checkout-content-card sticky-top" style="top: 20px;">
                    <div class="checkout-card-header">
                        <div>
                            <h3>Đơn Hàng Của Bạn</h3>
                            <p class="text-muted mb-0">{{ count($cartItems) }} sản phẩm</p>
                        </div>
                    </div>
                    
                    <div class="checkout-card-body">
                        {{-- Danh sách sản phẩm --}}
                        <div class="order-items-list">
                            @foreach($cartItems as $item)
                                @php
                                    $product = $item->product;
                                    $imageSrc = ProductHelper::getImageUrl($product);
                                @endphp
                                
                                <div class="order-item">
                                    <img 
                                        src="{{ $imageSrc }}" 
                                        alt="{{ $product->name }}"
                                    >
                                    <div class="order-item-info">
                                        <h6>{{ $product->name }}</h6>
                                        <small>
                                            @if($item->color)
                                                Màu: {{ $item->color }}
                                            @endif
                                            @if($item->size)
                                                | Size: {{ $item->size }}
                                            @endif
                                        </small>
                                        <div class="order-item-price">
                                            <span>x{{ $item->quantity }}</span>
                                            <strong>{{ ProductHelper::formatPrice($item->total_price) }}</strong>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Tổng tiền --}}
                        <div class="order-summary">
                            <div class="summary-row">
                                <span>Tạm tính:</span>
                                <strong>{{ ProductHelper::formatPrice($total) }}</strong>
                            </div>

                            <div class="summary-row">
                                <span>Phí vận chuyển:</span>
                                <span class="text-success">
                                    <i class="bi bi-check-circle me-1"></i>Miễn phí
                                </span>
                            </div>

                            <div class="summary-total">
                                <span>Tổng cộng:</span>
                                <strong>{{ ProductHelper::formatPrice($total) }}</strong>
                            </div>
                        </div>

                        {{-- Buttons --}}
                        <div class="checkout-actions">
                            <button type="button" class="checkout-btn-primary" id="placeOrderBtn">
                                <i class="bi bi-check-circle-fill me-2"></i>
                                Đặt hàng
                            </button>

                            <a href="{{ route('cart.index') }}" class="checkout-btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>
                                Quay lại giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Success Modal --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center py-5">
                <div class="success-animation mb-4">
                    <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
                </div>
                <h3 class="mb-3">Đặt hàng thành công!</h3>
                <p class="text-muted mb-4">
                    Mã đơn hàng: <strong id="orderNumber"></strong>
                </p>
                <p>Cảm ơn bạn đã mua hàng. Chúng tôi sẽ liên hệ với bạn sớm nhất!</p>
                <button type="button" class="btn btn-primary btn-lg mt-3" id="redirectHomeBtn">
                    <i class="bi bi-house-door me-2"></i>Về trang chủ
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* ========================================= */
/* CHECKOUT PAGE STYLES - PROFILE THEME */
/* ========================================= */

/* Hero Section */
.checkout-hero {
    background: var(--color-brand-dark);
    padding: 4rem 0 3rem;
    margin-bottom: 3rem;
}

.checkout-hero-content {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.checkout-hero-icon {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    border: 4px solid rgba(255, 255, 255, 0.726);
    display: flex;
    align-items: center;
    justify-content: center;
}

.checkout-hero-icon i {
    font-size: 60px;
    color: rgba(255, 255, 255, 0.9);
}

.checkout-hero-info h1 {
    color: var(--color-white);
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-family: 'Lora', serif;
}

.checkout-hero-info p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Main Section */
.checkout-main {
    padding: 0 0 4rem;
}

/* Content Card */
.checkout-content-card {
    background: var(--color-white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
}

.checkout-card-header {
    padding: 2rem;
    border-bottom: 1px solid var(--color-border);
}

.checkout-card-header h3 {
    margin: 0 0 0.25rem 0;
    font-size: 1.5rem;
    font-weight: 600;
    font-family: 'Lora', serif;
    color: var(--color-text);
}

.checkout-card-body {
    padding: 2rem;
}

/* Form Styles */
.checkout-form-group {
    margin-bottom: 2rem;
}

.checkout-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: var(--color-text);
    font-size: 0.95rem;
}

.checkout-label i {
    color: var(--color-text-light);
}

.checkout-input-wrapper {
    position: relative;
}

.checkout-input,
.checkout-textarea {
    width: 100%;
    padding: 0.875rem 1.25rem;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    font-size: 1rem;
    transition: all 0.2s ease;
    background: var(--color-brand-light);
}

.checkout-input:focus,
.checkout-textarea:focus {
    outline: none;
    border-color: var(--color-brand-dark);
    background: var(--color-white);
}

.checkout-input.is-valid,
.checkout-textarea.is-valid {
    border-color: var(--color-success);
    padding-right: 3rem;
}

.checkout-input.is-invalid,
.checkout-textarea.is-invalid {
    border-color: var(--color-danger);
}

.checkout-textarea {
    resize: vertical;
    min-height: 100px;
}

.checkout-help-text {
    display: block;
    margin-top: 0.5rem;
    color: var(--color-text-light);
    font-size: 0.875rem;
}

.invalid-feedback,
.valid-feedback {
    display: none;
    margin-top: 0.5rem;
    font-size: 0.875rem;
}

.invalid-feedback {
    color: var(--color-danger);
}

.valid-feedback {
    color: var(--color-success);
}

.was-validated .checkout-input:invalid ~ .invalid-feedback,
.was-validated .checkout-textarea:invalid ~ .invalid-feedback {
    display: block;
}

.checkout-input.is-valid ~ .valid-feedback,
.checkout-textarea.is-valid ~ .valid-feedback {
    display: block;
}

/* Payment Box */
.checkout-payment-box {
    margin-top: 2rem;
    padding: 1.5rem;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    background: var(--color-brand-light);
}

.payment-method {
    display: flex;
    gap: 1.25rem;
    align-items: center;
}

.payment-method i {
    font-size: 2rem;
    color: var(--color-brand-dark);
}

.payment-method h5 {
    margin: 0 0 0.25rem 0;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--color-text);
}

.payment-method p {
    margin: 0;
    color: var(--color-text-light);
    font-size: 0.9rem;
}

/* Order Items List */
.order-items-list {
    max-height: 400px;
    overflow-y: auto;
    margin-bottom: 1.5rem;
    padding-right: 0.5rem;
}

.order-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    border: 1px solid var(--color-border);
    border-radius: 8px;
    margin-bottom: 1rem;
    background: var(--color-brand-light);
    transition: all 0.2s ease;
}

.order-item:hover {
    border-color: var(--color-brand-dark);
}

.order-item img {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border-radius: 6px;
    flex-shrink: 0;
}

.order-item-info {
    flex: 1;
    min-width: 0;
}

.order-item-info h6 {
    margin: 0 0 0.5rem 0;
    font-size: 0.95rem;
    font-weight: 600;
    color: var(--color-text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.order-item-info small {
    display: block;
    color: var(--color-text-light);
    margin-bottom: 0.5rem;
}

.order-item-price {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.order-item-price span {
    color: var(--color-text-light);
}

.order-item-price strong {
    color: var(--color-brand-dark);
    font-size: 1.05rem;
}

/* Order Summary */
.order-summary {
    padding: 1.5rem;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    background: var(--color-brand-light);
    margin-bottom: 1.5rem;
}

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1rem;
    color: var(--color-text);
}

.summary-row:last-of-type {
    margin-bottom: 1.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--color-border);
}

.summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.summary-total span {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--color-text);
}

.summary-total strong {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--color-brand-dark);
}

/* Checkout Actions */
.checkout-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.checkout-btn-primary {
    width: 100%;
    padding: 0.875rem 2rem;
    background: var(--color-brand-dark);
    color: var(--color-white);
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.checkout-btn-primary:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.checkout-btn-primary:disabled {
    opacity: 0.6;
    cursor: not-allowed;
    transform: none;
}

.checkout-btn-secondary {
    width: 100%;
    padding: 0.875rem 2rem;
    background: var(--color-white);
    color: var(--color-text);
    border: 2px solid var(--color-border);
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    text-align: center;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.checkout-btn-secondary:hover {
    border-color: var(--color-brand-dark);
    color: var(--color-brand-dark);
}

/* Custom Payment Radio */
.custom-radio-payment {
    padding: 0;
    margin: 0;
}
.custom-radio-payment .form-check-input {
    display: none; /* Ẩn nút tròn mặc định đi */
}
.custom-radio-payment .form-check-label {
    cursor: pointer;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    padding: 1rem;
    transition: all 0.2s;
}
.custom-radio-payment .form-check-input:checked + .form-check-label {
    border-color: var(--color-brand-dark);
    background-color: #f8f9fa; /* Màu nền nhẹ khi chọn */
    box-shadow: 0 0 0 1px var(--color-brand-dark);
}
.payment-method-row {
    display: flex;
    align-items: center;
    gap: 1rem;
}
.payment-method-row i {
    font-size: 1.5rem;
}

/* Responsive */
@media (max-width: 991px) {
    .checkout-hero-content {
        flex-direction: column;
        text-align: center;
    }
    
    .order-items-list {
        max-height: 300px;
    }
}

/* Scrollbar Styling */
.order-items-list::-webkit-scrollbar {
    width: 6px;
}

.order-items-list::-webkit-scrollbar-track {
    background: var(--color-brand-light);
    border-radius: 10px;
}

.order-items-list::-webkit-scrollbar-thumb {
    background: var(--color-border);
    border-radius: 10px;
}

.order-items-list::-webkit-scrollbar-thumb:hover {
    background: var(--color-text-light);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    const checkoutForm = document.getElementById('checkoutForm');
    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
    
    // Input fields
    const nameInput = document.getElementById('customer_name');
    const emailInput = document.getElementById('customer_email');
    const phoneInput = document.getElementById('customer_phone');
    const addressInput = document.getElementById('customer_address');

    // ========== VALIDATION REAL-TIME ==========
    
    // Validate Họ tên
    nameInput.addEventListener('input', function() {
        const value = this.value.trim();
        const namePattern = /^[a-zA-ZÀ-ỹ\s]{3,100}$/;
        
        if (value === '') {
            this.classList.remove('is-valid', 'is-invalid');
        } else if (namePattern.test(value)) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    });

    // Validate Email
    emailInput.addEventListener('input', function() {
        const value = this.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if (value === '') {
            this.classList.remove('is-valid', 'is-invalid');
        } else if (emailPattern.test(value)) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    });

    // Validate Số điện thoại
    phoneInput.addEventListener('input', function() {
        // Chỉ cho phép nhập số
        this.value = this.value.replace(/[^0-9]/g, '');
        
        const value = this.value.trim();
        const phonePattern = /^0[35789][0-9]{8}$/;
        
        if (value === '') {
            this.classList.remove('is-valid', 'is-invalid');
        } else if (phonePattern.test(value)) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    });

    // Validate Địa chỉ
    addressInput.addEventListener('input', function() {
        const value = this.value.trim();
        
        if (value === '') {
            this.classList.remove('is-valid', 'is-invalid');
        } else if (value.length >= 15) {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        } else {
            this.classList.remove('is-valid');
            this.classList.add('is-invalid');
        }
    });

    // ========== XỬ LÝ VIETQR & PAYMENT METHOD ==========
    const paymentRadios = document.querySelectorAll('input[name="payment_method_radio"]');
    const paymentInput = document.getElementById('payment_method_input');
    const qrArea = document.getElementById('vietqr_area');
    const qrImage = document.getElementById('vietqr_image');
    
    // Dữ liệu từ PHP (Server) sang JS
    const bankId = '{{ $bankInfo['id'] }}';
    const bankAccount = '{{ $bankInfo['account'] }}';
    const bankTemplate = '{{ $bankInfo['template'] }}';
    const totalAmount = {{ $total }}; // Số tiền đơn hàng (Number)

    // Hàm tạo link VietQR
    function generateQR() {
        // Lấy SĐT khách hàng làm nội dung chuyển khoản (hoặc để mặc định)
        // Lưu ý: encodeURIComponent để xử lý ký tự đặc biệt nếu có
        const customerPhone = document.getElementById('customer_phone').value || 'KHACHHANG';
        const content = `TT ${customerPhone}`; 
        
        // Cập nhật text hiển thị
        document.getElementById('qr_content').textContent = content;

        // Tạo URL API VietQR
        // Cấu trúc: https://img.vietqr.io/image/<BANK_ID>-<ACCOUNT_NO>-<TEMPLATE>.png?amount=<AMOUNT>&addInfo=<CONTENT>
        const qrUrl = `https://img.vietqr.io/image/${bankId}-${bankAccount}-${bankTemplate}.png?amount=${totalAmount}&addInfo=${encodeURIComponent(content)}`;
        
        qrImage.src = qrUrl;
    }

    // Lắng nghe sự kiện thay đổi radio button
    paymentRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            // 1. Cập nhật value cho input hidden để gửi về server
            paymentInput.value = this.value;

            // 2. Hiển thị/Ẩn vùng QR
            if (this.value === 'banking') {
                generateQR(); // Tạo mã ngay khi chọn
                qrArea.style.display = 'block';
                
                // Cập nhật QR lại nếu khách đổi số điện thoại (để nội dung ck chính xác)
                document.getElementById('customer_phone').addEventListener('input', generateQR);
            } else {
                qrArea.style.display = 'none';
                document.getElementById('customer_phone').removeEventListener('input', generateQR);
            }
        });
    });


    // ========== XỬ LÝ ĐẶT HÀNG ==========
    
    placeOrderBtn.addEventListener('click', function() {
        // Kích hoạt validation
        checkoutForm.classList.add('was-validated');
        
        // Kiểm tra form
        if (!checkoutForm.checkValidity()) {
            const firstInvalid = checkoutForm.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.focus();
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }
        
        // Form hợp lệ, tiếp tục
        placeOrderBtn.disabled = true;
        placeOrderBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';

        const formData = new FormData(checkoutForm);

        fetch('{{ route('checkout.process') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': formData.get('_token'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams(formData)
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('orderNumber').textContent = data.order_number;
                successModal.show();
                
                // Cập nhật cart count
                if (typeof updateCartCount === 'function') {
                    updateCartCount();
                }
            } else {
                const errorMsg = data.message || 'Có lỗi xảy ra, vui lòng thử lại';
                
                // Dùng Toast nếu có, không thì dùng alert
                if (typeof window.showToast === 'function') {
                    window.showToast(errorMsg, 'error');
                } else {
                    alert(errorMsg);
                }
                
                placeOrderBtn.disabled = false;
                placeOrderBtn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Đặt hàng';
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            
            const errorMsg = 'Có lỗi xảy ra: ' + error.message;
            if (typeof window.showToast === 'function') {
                window.showToast(errorMsg, 'error');
            } else {
                alert(errorMsg);
            }
            
            placeOrderBtn.disabled = false;
            placeOrderBtn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Đặt hàng';
        });
    });

    // Xử lý nút "Về trang chủ"
    document.getElementById('redirectHomeBtn').addEventListener('click', function() {
        window.location.href = '{{ route('home') }}';
    });
});
</script>
@endpush