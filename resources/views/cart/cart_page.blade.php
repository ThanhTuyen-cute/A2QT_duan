@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
@endphp

{{-- Hero Section giống Profile/Checkout --}}
<div class="cart-hero">
    <div class="container">
        <div class="cart-hero-content">
            <div class="cart-hero-icon">
                <i class="bi bi-cart3"></i>
            </div>
            <div class="cart-hero-info">
                <h1>Giỏ Hàng Của Bạn</h1>
                <p>
                    @if($cartItems->isEmpty())
                        Giỏ hàng đang trống
                    @else
                        {{ $cartItems->count() }} sản phẩm
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="cart-main">
    <div class="container">
        @if($cartItems->isEmpty())
            {{-- Empty Cart --}}
            <div class="cart-empty-card">
                <div class="empty-cart-icon">
                    <i class="bi bi-cart-x"></i>
                </div>
                <h3>Giỏ Hàng Trống</h3>
                <p>Bạn chưa có sản phẩm nào trong giỏ hàng</p>
                <a href="{{ route('home') }}" class="cart-btn-primary">
                    <i class="bi bi-shop me-2"></i>Tiếp tục mua sắm
                </a>
            </div>
        @else
            <div class="row g-4">
                {{-- Danh sách sản phẩm --}}
                <div class="col-lg-8">
                    <div class="cart-content-card">
                        {{-- Header --}}
                        <div class="cart-card-header">
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center">
                                    <input type="checkbox" class="cart-checkbox" id="selectAll">
                                    <label for="selectAll" class="cart-checkbox-label">
                                        Chọn tất cả (<span id="totalItemCount">{{ $cartItems->count() }}</span> sản phẩm)
                                    </label>
                                </div>
                                <button class="cart-btn-delete-selected" id="deleteSelected" style="display: none;">
                                    <i class="bi bi-trash me-1"></i>Xóa đã chọn
                                </button>
                            </div>
                        </div>

                        {{-- Body --}}
                        <div class="cart-card-body">
                            @foreach($cartItems as $item)
                                @php
                                    $product = $item->product;
                                    $imageSrc = ProductHelper::getImageUrl($product);
                                    $price = ProductHelper::getDisplayPrice($product);
                                @endphp
                                
                                <div class="cart-product-item" data-item-id="{{ $item->id }}">
                                    {{-- Checkbox --}}
                                    <div class="item-checkbox-wrapper">
                                        <input type="checkbox" class="cart-checkbox item-checkbox">
                                    </div>

                                    {{-- Image --}}
                                    <div class="item-image">
                                        <img src="{{ $imageSrc }}" alt="{{ $product->name }}">
                                    </div>

                                    {{-- Info --}}
                                    <div class="item-info">
                                        <h6>{{ $product->name }}</h6>
                                        <div class="item-meta">
                                            <span class="item-color">
                                                <span class="color-dot" style="background-color: {{ ProductHelper::getColorHex($item->color) }};"></span>
                                                {{ $item->color }}
                                            </span>
                                            <span class="item-size">Size: {{ $item->size }}</span>
                                        </div>
                                        <div class="item-price-mobile">{{ ProductHelper::formatPrice($price) }}</div>
                                    </div>

                                    {{-- Price (Desktop) --}}
                                    <div class="item-price">
                                        {{ ProductHelper::formatPrice($price) }}
                                    </div>

                                    {{-- Quantity --}}
                                    <div class="item-quantity">
                                        <div class="quantity-control">
                                            <button class="qty-btn decrease-qty" type="button">
                                                <i class="bi bi-dash"></i>
                                            </button>
                                            <input type="number" class="qty-input quantity-input" 
                                                   value="{{ $item->quantity }}" min="1" max="99" readonly>
                                            <button class="qty-btn increase-qty" type="button">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Total --}}
                                    <div class="item-total">
                                        <span class="item-total-value">{{ ProductHelper::formatPrice($item->total_price) }}</span>
                                    </div>

                                    {{-- Remove --}}
                                    <div class="item-remove">
                                        <button class="cart-btn-remove remove-item" title="Xóa sản phẩm">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tóm tắt đơn hàng --}}
                <div class="col-lg-4">
                    <div class="cart-content-card sticky-top" style="top: 20px;">
                        <div class="cart-card-header">
                            <h3>Tóm Tắt Đơn Hàng</h3>
                        </div>

                        <div class="cart-card-body">
                            <div class="cart-summary">
                                <div class="summary-row">
                                    <span>Tạm tính:</span>
                                    <strong id="cart-subtotal">{{ ProductHelper::formatPrice($total) }}</strong>
                                </div>

                                <div class="summary-row">
                                    <span>Phí vận chuyển:</span>
                                    <span class="text-success">
                                        <i class="bi bi-check-circle me-1"></i>Miễn phí
                                    </span>
                                </div>

                                <div class="summary-total">
                                    <span>Tổng cộng:</span>
                                    <strong id="cart-total">{{ ProductHelper::formatPrice($total) }}</strong>
                                </div>
                            </div>

                            <div class="cart-actions">
                                <a href="{{ route('checkout.index') }}" class="cart-btn-primary">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Tiến hành Thanh toán
                                </a>

                                <a href="{{ route('home') }}" class="cart-btn-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>
                                    Tiếp tục mua sắm
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection

@push('styles')
<style>
/* ========================================= */
/* CART PAGE STYLES - PROFILE THEME */
/* ========================================= */

/* Hero Section */
.cart-hero {
    background: var(--color-brand-dark);
    padding: 4rem 0 3rem;
    margin-bottom: 3rem;
}

.cart-hero-content {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.cart-hero-icon {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.1);
    border: 4px solid rgba(255, 255, 255, 0.2);
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-hero-icon i {
    font-size: 60px;
    color: rgba(255, 255, 255, 0.9);
}

.cart-hero-info h1 {
    color: var(--color-white);
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    font-family: 'Lora', serif;
}

.cart-hero-info p {
    color: rgba(255, 255, 255, 0.7);
    margin: 0;
}

/* Main Section */
.cart-main {
    padding: 0 0 4rem;
}

/* Content Card */
.cart-content-card {
    background: var(--color-white);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
}

.cart-card-header {
    padding: 1.5rem 2rem;
    border-bottom: 1px solid var(--color-border);
    background: var(--color-brand-light);
}

.cart-card-header h3 {
    margin: 0;
    font-size: 1.3rem;
    font-weight: 600;
    font-family: 'Lora', serif;
    color: var(--color-text);
}

.cart-card-body {
    padding: 1.5rem;
}

/* Empty Cart */
.cart-empty-card {
    background: var(--color-white);
    border-radius: 12px;
    padding: 4rem 2rem;
    text-align: center;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
}

.empty-cart-icon {
    width: 120px;
    height: 120px;
    margin: 0 auto 2rem;
    border-radius: 50%;
    background: var(--color-brand-light);
    display: flex;
    align-items: center;
    justify-content: center;
}

.empty-cart-icon i {
    font-size: 60px;
    color: var(--color-text-light);
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.cart-empty-card h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--color-text);
    margin-bottom: 0.5rem;
}

.cart-empty-card p {
    color: var(--color-text-light);
    margin-bottom: 2rem;
}

/* Checkbox */
.cart-checkbox {
    width: 18px;
    height: 18px;
    cursor: pointer;
    border: 2px solid var(--color-border);
    border-radius: 4px;
}

.cart-checkbox:checked {
    background-color: var(--color-brand-dark);
    border-color: var(--color-brand-dark);
}

.cart-checkbox-label {
    margin-left: 0.75rem;
    font-weight: 600;
    cursor: pointer;
    color: var(--color-text);
    user-select: none;
}

/* Delete Selected Button */
.cart-btn-delete-selected {
    padding: 0.5rem 1rem;
    background: var(--color-white);
    color: var(--color-danger);
    border: 2px solid var(--color-danger);
    border-radius: 8px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.cart-btn-delete-selected:hover {
    background: var(--color-danger);
    color: var(--color-white);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
}

/* Product Item */
.cart-product-item {
    display: grid;
    grid-template-columns: 40px 80px 1fr 100px 140px 135px 40px;
    gap: 1rem;
    align-items: center;
    padding: 1.5rem;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    margin-bottom: 1rem;
    background: var(--color-brand-light);
    transition: all 0.2s ease;
}

.cart-product-item:hover {
    border-color: var(--color-brand-dark);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
}

.cart-product-item:last-child {
    margin-bottom: 0;
}

.item-checkbox-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
}

.item-image {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    overflow: hidden;
    flex-shrink: 0;
}

.item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.item-info {
    min-width: 0;
}

.item-info h6 {
    margin: 0 0 0.5rem 0;
    font-size: 1rem;
    font-weight: 600;
    color: var(--color-text);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.item-meta {
    display: flex;
    gap: 1rem;
    font-size: 0.875rem;
    color: var(--color-text-light);
}

.item-color {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.color-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    border: 1px solid var(--color-border);
}

.item-price-mobile {
    display: none;
    margin-top: 0.5rem;
    font-weight: 600;
    color: var(--color-brand-dark);
}

.item-price {
    font-weight: 600;
    color: var(--color-text);
}

/* Quantity Control */
.quantity-control {
    display: flex;
    border: 2px solid var(--color-border);
    border-radius: 8px;
    overflow: hidden;
    background: var(--color-white);
    width: fit-content;
}

.qty-btn {
    width: 36px;
    height: 36px;
    border: none;
    background: var(--color-white);
    color: var(--color-text);
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.qty-btn:hover {
    background: var(--color-brand-dark);
    color: var(--color-white);
}

.qty-input {
     width: 50px;
    height: 36px;
    border: none;
    border-left: 1px solid var(--color-border);
    border-right: 1px solid var(--color-border);
        
    /* Quan trọng: Căn giữa text và bỏ padding thừa */
    text-align: center; 
    padding: 0; 
        
    font-weight: 600;
    background: var(--color-white);

    /* Fix lỗi hiển thị trên Firefox */
    -moz-appearance: textfield; 
}
.qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }

.qty-input:focus {
    outline: none;
}

.item-total {
    text-align: right;
}

.item-total-value {
    font-size: 1rem;
    font-weight: 700;
    color: var(--color-brand-dark);
}

/* Remove Button */
.cart-btn-remove {
    width: 36px;
    height: 36px;
    padding: 0;
    background: var(--color-white);
    color: var(--color-danger);
    border: 2px solid var(--color-border);
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-btn-remove:hover {
    background: var(--color-danger);
    color: var(--color-white);
    border-color: var(--color-danger);
    transform: scale(1.1);
}

/* Cart Summary */
.cart-summary {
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

/* Cart Actions */
.cart-actions {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.cart-btn-primary {
    width: 100%;
    padding: 0.875rem 2rem;
    background: var(--color-brand-dark);
    color: var(--color-white);
    border: none;
    border-radius: 8px;
    font-weight: 600;
    font-size: 1rem;
    text-decoration: none;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cart-btn-primary:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    color: var(--color-white);
}

.cart-btn-secondary {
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

.cart-btn-secondary:hover {
    border-color: var(--color-brand-dark);
    color: var(--color-brand-dark);
}

/* Loading State */
.cart-product-item.updating {
    opacity: 0.6;
    pointer-events: none;
}

/* Responsive */
/* Responsive Styles - Cập nhật mới */

/* Tablet & Mobile Landscape (< 992px) */
@media (max-width: 991.98px) {
    .cart-hero-content {
        flex-direction: column;
        text-align: center;
        gap: 1rem;
    }

    .cart-hero {
        padding: 3rem 0 2rem; /* Giảm padding */
    }

    .cart-product-item {
        /* Chuyển sang flexbox dọc hoặc grid đơn giản hơn */
        display: flex;
        flex-wrap: wrap;
        position: relative; /* Để định vị nút xóa */
        padding: 1rem;
        gap: 1rem;
    }

    /* Checkbox */
    .item-checkbox-wrapper {
        position: absolute;
        top: 1rem;
        left: 1rem;
        z-index: 2;
    }

    /* Ảnh sản phẩm */
    .item-image {
        width: 100px; /* Tăng kích thước ảnh */
        height: 100px;
        margin-left: 2rem; /* Chừa chỗ cho checkbox */
    }

    /* Thông tin sản phẩm */
    .item-info {
        flex: 1;
        min-width: 150px;
        padding-right: 2.5rem; /* Chừa chỗ cho nút xóa */
    }

    .item-info h6 {
        white-space: normal; /* Cho phép xuống dòng tên SP */
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    /* Giá tiền Mobile */
    .item-price {
        display: none; /* Ẩn cột giá Desktop */
    }

    .item-price-mobile {
        display: block;
        font-size: 1rem;
        margin-top: 0.25rem;
        color: var(--color-danger); /* Màu đỏ cho nổi bật */
    }

    /* Nút xóa (Đưa lên góc trên phải) */
    .item-remove {
        position: absolute;
        top: 1rem;
        right: 1rem;
    }

    .cart-btn-remove {
        border: none;
        background: transparent;
        color: #999;
    }
    .cart-btn-remove:hover {
        background: transparent;
        color: var(--color-danger);
        transform: none;
    }

    /* Số lượng & Tổng tiền (Đưa xuống dòng dưới) */
    .item-quantity {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 0.5rem;
        padding-top: 1rem;
        border-top: 1px dashed var(--color-border);
    }

    .quantity-control {
        margin: 0; /* Reset margin */
    }

    .item-total {
        text-align: right;
    }
    
    .item-total::before {
        content: "Tổng: ";
        font-size: 0.9rem;
        color: var(--color-text-light);
        font-weight: normal;
    }
}

/* Mobile Portrait (< 576px) */
@media (max-width: 575.98px) {
    .cart-card-header {
        padding: 1rem;
    }
    
    .cart-card-body {
        padding: 1rem;
    }

    .item-image {
        width: 80px;
        height: 80px;
    }

    .item-info h6 {
        font-size: 0.95rem;
    }

    .item-quantity {
        flex-direction: row; /* Giữ hàng ngang */
        align-items: center;
    }
    
    .item-total-value {
        font-size: 0.95rem;
    }

    /* Tóm tắt đơn hàng sticky dưới cùng (tùy chọn) */
    .col-lg-4 .cart-content-card.sticky-top {
        position: relative;
        top: 0 !important;
        z-index: 1;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    // ===================================
    // CHECKBOX SELECTION
    // ===================================
    
    const selectAllCheckbox = document.getElementById('selectAll');
    const itemCheckboxes = document.querySelectorAll('.item-checkbox');
    const deleteSelectedBtn = document.getElementById('deleteSelected');
    
    // Chọn tất cả
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('change', function() {
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateDeleteButton();
        });
    }
    
    // Chọn từng item
    itemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectAll();
            updateDeleteButton();
        });
    });
    
    // Cập nhật trạng thái "Chọn tất cả"
    function updateSelectAll() {
        const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
        const someChecked = Array.from(itemCheckboxes).some(cb => cb.checked);
        
        if (selectAllCheckbox) {
            selectAllCheckbox.checked = allChecked;
            selectAllCheckbox.indeterminate = someChecked && !allChecked;
        }
    }
    
    // Hiện/ẩn nút "Xóa đã chọn"
    function updateDeleteButton() {
        const checkedCount = Array.from(itemCheckboxes).filter(cb => cb.checked).length;
        if (deleteSelectedBtn) {
            if (checkedCount > 0) {
                deleteSelectedBtn.style.display = 'inline-block';
                deleteSelectedBtn.innerHTML = `<i class="bi bi-trash me-1"></i>Xóa đã chọn (${checkedCount})`;
            } else {
                deleteSelectedBtn.style.display = 'none';
            }
        }
    }
    
    // ===================================
    // DELETE SELECTED ITEMS
    // ===================================
    
    if (deleteSelectedBtn) {
        deleteSelectedBtn.addEventListener('click', function() {
            const selectedItems = Array.from(itemCheckboxes)
                .filter(cb => cb.checked)
                .map(cb => cb.closest('.cart-product-item'));
            
            if (selectedItems.length === 0) return;
            
            const itemCount = selectedItems.length;
            if (confirm(`Bạn có chắc muốn xóa ${itemCount} sản phẩm đã chọn?`)) {
                deleteMultipleItems(selectedItems);
            }
        });
    }
    
    function deleteMultipleItems(items) {
        const itemIds = items.map(item => item.dataset.itemId);
        
        // Hiệu ứng loading
        items.forEach(item => item.classList.add('updating'));
        
        // Xóa tuần tự
        let deletePromises = itemIds.map(id => {
            return fetch(`/cart/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });
        });
        
        Promise.all(deletePromises)
            .then(responses => Promise.all(responses.map(r => r.json())))
            .then(results => {
                const allSuccess = results.every(r => r.success);
                
                if (allSuccess) {
                    // Hiệu ứng fade out
                    items.forEach(item => {
                        item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(-20px)';
                    });
                    
                    setTimeout(() => {
                        items.forEach(item => item.remove());
                        
                        // Kiểm tra nếu giỏ rỗng
                        const remainingItems = document.querySelectorAll('.cart-product-item');
                        if (remainingItems.length === 0) {
                            location.reload();
                        } else {
                            // Cập nhật tổng tiền ngay lập tức
                            updateCartTotal();
                            
                            // Cập nhật số lượng sản phẩm trong header
                            updateItemCount();
                            
                            // Cập nhật lại UI
                            updateSelectAll();
                            updateDeleteButton();
                            if (typeof updateCartCount === 'function') {
                                updateCartCount();
                            }
                        }
                    }, 300);
                } else {
                    alert('Có lỗi xảy ra khi xóa một số sản phẩm');
                    items.forEach(item => item.classList.remove('updating'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Có lỗi xảy ra, vui lòng thử lại');
                items.forEach(item => item.classList.remove('updating'));
            });
    }
    
    // ===================================
    // QUANTITY CONTROLS
    // ===================================
    
    // Tăng số lượng
    document.querySelectorAll('.increase-qty').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartItem = this.closest('.cart-product-item');
            const input = cartItem.querySelector('.quantity-input');
            let qty = parseInt(input.value);
            
            if (qty < 99) {
                input.value = qty + 1;
                updateQuantity(cartItem);
            }
        });
    });
    
    // Giảm số lượng
    document.querySelectorAll('.decrease-qty').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartItem = this.closest('.cart-product-item');
            const input = cartItem.querySelector('.quantity-input');
            let qty = parseInt(input.value);
            
            if (qty > 1) {
                input.value = qty - 1;
                updateQuantity(cartItem);
            }
        });
    });
    
    // ===================================
    // REMOVE SINGLE ITEM
    // ===================================
    
    document.querySelectorAll('.remove-item').forEach(btn => {
        btn.addEventListener('click', function() {
            const cartItem = this.closest('.cart-product-item');
            const productName = cartItem.querySelector('h6').textContent;
            
            if (confirm(`Bạn có chắc muốn xóa "${productName}" khỏi giỏ hàng?`)) {
                removeItem(cartItem);
            }
        });
    });
});

// ===================================
// UPDATE QUANTITY FUNCTION
// ===================================
function updateQuantity(itemElement) {
    const itemId = itemElement.dataset.itemId;
    const quantity = itemElement.querySelector('.quantity-input').value;
    
    itemElement.classList.add('updating');
    
    fetch(`/cart/${itemId}`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ quantity: parseInt(quantity) })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Cập nhật giá item
            const itemTotal = itemElement.querySelector('.item-total-value');
            itemTotal.textContent = new Intl.NumberFormat('vi-VN').format(data.itemTotal) + ' VNĐ';
            
            // Cập nhật tổng giỏ hàng
            const subtotal = document.getElementById('cart-subtotal');
            const total = document.getElementById('cart-total');
            
            if (subtotal && total) {
                const formattedTotal = new Intl.NumberFormat('vi-VN').format(data.cartTotal) + ' VNĐ';
                subtotal.textContent = formattedTotal;
                total.textContent = formattedTotal;
            }
            
            if (typeof updateCartCount === 'function') {
                updateCartCount();
            }
            
            // Hiệu ứng thành công
            itemElement.style.backgroundColor = '#d4edda';
            setTimeout(() => {
                itemElement.style.backgroundColor = '';
            }, 500);
        } else {
            alert(data.message || 'Có lỗi xảy ra khi cập nhật số lượng');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại');
    })
    .finally(() => {
        itemElement.classList.remove('updating');
    });
}

// ===================================
// REMOVE ITEM FUNCTION
// ===================================
function removeItem(itemElement) {
    const itemId = itemElement.dataset.itemId;
    
    itemElement.classList.add('updating');
    
    fetch(`/cart/${itemId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Hiệu ứng fade out
            itemElement.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            itemElement.style.opacity = '0';
            itemElement.style.transform = 'translateX(-20px)';
            
            setTimeout(() => {
                itemElement.remove();
                
                const remainingItems = document.querySelectorAll('.cart-product-item');
                if (remainingItems.length === 0) {
                    location.reload();
                } else {
                    // Cập nhật tổng tiền ngay lập tức
                    updateCartTotal();
                    
                    // Cập nhật số lượng sản phẩm trong header
                    updateItemCount();
                    
                    if (typeof updateCartCount === 'function') {
                        updateCartCount();
                    }
                }
            }, 300);
        } else {
            alert(data.message || 'Có lỗi xảy ra khi xóa sản phẩm');
            itemElement.classList.remove('updating');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Có lỗi xảy ra, vui lòng thử lại');
        itemElement.classList.remove('updating');
    });
}

// ===================================
// HÀM CẬP NHẬT TỔNG TIỀN
// ===================================
function updateCartTotal() {
    // Tính tổng tiền từ các item còn lại trong DOM
    let total = 0;
    document.querySelectorAll('.cart-product-item').forEach(item => {
        const itemTotalText = item.querySelector('.item-total-value').textContent;
        // Loại bỏ dấu chấm và "VNĐ", chuyển thành số
        const itemTotal = parseInt(itemTotalText.replace(/\./g, '').replace('VNĐ', '').trim());
        total += itemTotal;
    });
    
    // Cập nhật hiển thị
    const formattedTotal = new Intl.NumberFormat('vi-VN').format(total) + ' VNĐ';
    const subtotal = document.getElementById('cart-subtotal');
    const totalElement = document.getElementById('cart-total');
    
    if (subtotal) subtotal.textContent = formattedTotal;
    if (totalElement) totalElement.textContent = formattedTotal;
    
    // Hiệu ứng highlight
    if (totalElement) {
        totalElement.style.transition = 'all 0.3s ease';
        totalElement.style.color = '#28a745';
        setTimeout(() => {
            totalElement.style.color = '';
        }, 500);
    }
}

// ===================================
// HÀM CẬP NHẬT SỐ LƯỢNG SẢN PHẨM
// ===================================
function updateItemCount() {
    const remainingItems = document.querySelectorAll('.cart-product-item');
    const itemCount = remainingItems.length;
    const countElement = document.getElementById('totalItemCount');
    
    if (countElement) {
        countElement.textContent = itemCount;
        
        // Hiệu ứng highlight
        countElement.style.transition = 'all 0.3s ease';
        countElement.style.color = '#dc3545';
        countElement.style.fontWeight = '700';
        setTimeout(() => {
            countElement.style.color = '';
            countElement.style.fontWeight = '';
        }, 500);
    }
}
</script>
@endpush