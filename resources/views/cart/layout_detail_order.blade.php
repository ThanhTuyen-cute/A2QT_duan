@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
    use Carbon\Carbon;
    
    $statusConfig = [
        'pending' => [
            'label' => 'Chờ xác nhận', 
            'color' => 'warning', 
            'icon' => 'bi-clock-history',
            'desc' => 'Đơn hàng đang chờ shop xác nhận',
            'bg' => '#FFF9E6'
        ],
        'processing' => [
            'label' => 'Đang xử lý', 
            'color' => 'info', 
            'icon' => 'bi-gear',
            'desc' => 'Shop đang chuẩn bị hàng',
            'bg' => '#E6F4FF'
        ],
        'shipping' => [
            'label' => 'Đang giao hàng', 
            'color' => 'primary', 
            'icon' => 'bi-truck',
            'desc' => 'Đơn hàng đang được giao đến bạn',
            'bg' => '#F0E6FF'
        ],
        'completed' => [
            'label' => 'Hoàn thành', 
            'color' => 'success', 
            'icon' => 'bi-check-circle',
            'desc' => 'Đơn hàng đã được giao thành công',
            'bg' => '#E6F7ED'
        ],
        'cancelled' => [
            'label' => 'Đã hủy', 
            'color' => 'secondary', 
            'icon' => 'bi-x-circle',
            'desc' => 'Đơn hàng đã bị hủy',
            'bg' => '#F5F5F5'
        ]
    ];
    
    $status = $statusConfig[$order->status];
    $orderDate = Carbon::parse($order->created_at)->timezone('Asia/Ho_Chi_Minh');
@endphp

<div class="order-detail-page-modern">
    <div class="container py-4">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb-custom-modern">
                <li class="breadcrumb-item-modern">
                    <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Trang chủ</a>
                </li>
                <li class="breadcrumb-item-modern">
                    <a href="{{ route('orders.index') }}"><i class="bi bi-bag-check"></i> Đơn hàng</a>
                </li>
                <li class="breadcrumb-item-modern active">{{ $order->order_number }}</li>
            </ol>
        </nav>

        {{-- Header Card --}}
        <div class="detail-header-card-modern mb-4">
            <div class="header-gradient-modern">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <div class="header-icon-detail">
                                <i class="bi bi-receipt-cutoff"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">Chi tiết đơn hàng</h4>
                                <div class="order-meta-detail">
                                    <span class="order-code-detail">{{ $order->order_number }}</span>
                                    <span class="separator-detail">•</span>
                                    <span class="order-time-detail">
                                        <i class="bi bi-clock"></i> {{ $orderDate->format('d/m/Y • H:i') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="status-badge-large-modern" style="background: {{ $status['bg'] }}">
                        <i class="{{ $status['icon'] }}"></i>
                        <div>
                            <div class="status-label-large">{{ $status['label'] }}</div>
                            <div class="status-desc-large">{{ $status['desc'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Timeline Card --}}
        <div class="timeline-card-modern mb-4">
            <div class="card-header-custom-modern">
                <i class="bi bi-signpost-2"></i>
                <span>Tiến độ đơn hàng</span>
            </div>
            <div class="card-body-custom-modern">
                <div class="modern-timeline-progress">
                    <div class="timeline-step-modern {{ in_array($order->status, ['pending', 'processing', 'shipping', 'completed']) ? 'active' : '' }}">
                        <div class="step-icon-modern"><i class="bi bi-clock-history"></i></div>
                        <div class="step-content-modern">
                            <div class="step-title-modern">Chờ xác nhận</div>
                            <div class="step-time-modern">{{ $orderDate->format('d/m/Y H:i') }}</div>
                        </div>
                    </div>

                    <div class="timeline-step-modern {{ in_array($order->status, ['processing', 'shipping', 'completed']) ? 'active' : '' }}">
                        <div class="step-icon-modern"><i class="bi bi-gear"></i></div>
                        <div class="step-content-modern">
                            <div class="step-title-modern">Đang xử lý</div>
                            @if($order->processing_at)
                                <div class="step-time-modern">{{ Carbon::parse($order->processing_at)->format('d/m/Y H:i') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="timeline-step-modern {{ in_array($order->status, ['shipping', 'completed']) ? 'active' : '' }}">
                        <div class="step-icon-modern"><i class="bi bi-truck"></i></div>
                        <div class="step-content-modern">
                            <div class="step-title-modern">Đang giao hàng</div>
                            @if($order->shipped_at)
                                <div class="step-time-modern">{{ Carbon::parse($order->shipped_at)->format('d/m/Y H:i') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="timeline-step-modern {{ $order->status === 'completed' ? 'active' : '' }}">
                        <div class="step-icon-modern"><i class="bi bi-check-circle"></i></div>
                        <div class="step-content-modern">
                            <div class="step-title-modern">Hoàn thành</div>
                            @if($order->completed_at)
                                <div class="step-time-modern">{{ Carbon::parse($order->completed_at)->format('d/m/Y H:i') }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                @if($order->status === 'cancelled')
                    <div class="cancelled-alert-modern">
                        <i class="bi bi-x-circle-fill"></i>
                        <div>
                            <strong>Đơn hàng đã bị hủy</strong>
                            @if($order->cancelled_at)
                                <div class="cancelled-time">{{ Carbon::parse($order->cancelled_at)->format('d/m/Y H:i') }}</div>
                            @endif
                            @if($order->admin_note)
                                <div class="cancelled-reason">Lý do: {{ $order->admin_note }}</div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-4">
            {{-- Main Content --}}
            <div class="col-lg-8">
                {{-- Products Card --}}
                <div class="products-card-modern">
                    <div class="card-header-custom-modern">
                        <i class="bi bi-bag"></i>
                        <span>Sản phẩm ({{ $order->orderItems->count() }})</span>
                    </div>
                    <div class="card-body-custom-modern">
                        @foreach($order->orderItems as $item)
                            <div class="product-item-detail {{ !$loop->last ? 'border-bottom' : '' }}">
                                <div class="product-image-detail">
                                    @if($item->product)
                                        <img src="{{ ProductHelper::getImageUrl($item->product) }}" 
                                            alt="{{ $item->product_name }}">
                                    @else
                                        <div class="no-image-detail">
                                            <i class="bi bi-image"></i>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="product-info-detail">
                                    <h6 class="product-name-detail">{{ $item->product_name }}</h6>
                                    <div class="product-variants-detail">
                                        @if($item->color)
                                            <span class="variant-tag-detail">
                                                <span class="color-dot" style="background: {{ ProductHelper::getColorHex($item->color) }}"></span>
                                                {{ $item->color }}
                                            </span>
                                        @endif
                                        @if($item->size)
                                            <span class="variant-tag-detail">Size: {{ $item->size }}</span>
                                        @endif
                                        <span class="variant-tag-detail">×{{ $item->quantity }}</span>
                                    </div>
                                    
                                    {{-- Nút đánh giá --}}
                                    @if($order->status === 'completed')
                                        @php
                                            $hasReviewed = \App\Models\Review::where('order_id', $order->id)
                                                ->where('product_id', $item->product_id)
                                                ->exists();
                                        @endphp
                                        
                                        <div class="mt-2">
                                            @if(!$hasReviewed)
                                                <button 
                                                    class="btn btn-sm btn-outline-dark review-btn"
                                                    data-order-id="{{ $order->id }}"
                                                    data-product-id="{{ $item->product_id }}"
                                                    data-product-name="{{ $item->product_name }}"
                                                >
                                                    <i class="bi bi-star me-1"></i>Đánh giá sản phẩm
                                                </button>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="bi bi-check-circle me-1"></i>Đã đánh giá
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="product-pricing-detail">
                                    <div class="unit-price-detail">{{ ProductHelper::formatPrice($item->price) }}</div>
                                    <div class="total-price-detail">{{ ProductHelper::formatPrice($item->total) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                {{-- Summary Card --}}
                <div class="summary-card-modern sticky-top mb-4">
                    <div class="card-header-custom-modern">
                        <i class="bi bi-calculator"></i>
                        <span>Tóm tắt đơn hàng</span>
                    </div>
                    <div class="card-body-custom-modern">
                        <div class="summary-row-modern">
                            <span>Tạm tính</span>
                            <strong>{{ ProductHelper::formatPrice($order->total_amount) }}</strong>
                        </div>
                        <div class="summary-row-modern">
                            <span>Phí vận chuyển</span>
                            <span class="text-success">
                                <i class="bi bi-check-circle-fill me-1"></i>Miễn phí
                            </span>
                        </div>
                        <div class="summary-divider-modern"></div>
                        <div class="summary-total-modern">
                            <span>Tổng cộng</span>
                            <strong>{{ ProductHelper::formatPrice($order->total_amount) }}</strong>
                        </div>
                        <div class="payment-badge-modern">
                            <i class="bi bi-cash-coin"></i>
                            <span>Thanh toán khi nhận hàng (COD)</span>
                        </div>
                    </div>
                </div>

                {{-- Customer Info Card --}}
                <div class="info-card-modern mb-4">
                    <div class="card-header-custom-modern">
                        <i class="bi bi-person"></i>
                        <span>Thông tin người nhận</span>
                    </div>
                    <div class="card-body-custom-modern">
                        <div class="info-row-modern">
                            <i class="bi bi-person-fill"></i>
                            <strong>{{ $order->customer_name }}</strong>
                        </div>
                        <div class="info-row-modern">
                            <i class="bi bi-telephone-fill"></i>
                            <span>{{ $order->customer_phone }}</span>
                        </div>
                        <div class="info-row-modern">
                            <i class="bi bi-envelope-fill"></i>
                            <span>{{ $order->customer_email }}</span>
                        </div>
                        <div class="info-divider-modern"></div>
                        <div class="info-row-modern">
                            <i class="bi bi-geo-alt-fill"></i>
                            <span>{{ $order->customer_address }}</span>
                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="action-buttons-modern">
                    <a href="{{ route('orders.index') }}" class="btn-action-modern btn-secondary-modern">
                        <i class="bi bi-arrow-left"></i>
                        <span>Quay lại danh sách</span>
                    </a>
                    
                    @if($order->status === 'pending')
                        <button class="btn-action-modern btn-danger-modern" id="cancelOrderBtn" data-order-id="{{ $order->id }}">
                            <i class="bi bi-x-circle"></i>
                            <span>Hủy đơn hàng</span>
                        </button>
                    @elseif(in_array($order->status, ['processing', 'shipping']))
                        <div class="alert-info-box-modern">
                            <i class="bi bi-info-circle-fill"></i>
                            <span>Đơn hàng đang được xử lý, không thể hủy. Vui lòng liên hệ shop nếu cần hỗ trợ.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal đánh giá --}}
<div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-star me-2"></i>Đánh giá sản phẩm
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="fw-bold mb-3" id="reviewProductName"></p>
                
                <div class="mb-3">
                    <label class="form-label">Đánh giá của bạn <span class="text-danger">*</span></label>
                    <div class="star-rating">
                        <i class="bi bi-star" data-rating="1"></i>
                        <i class="bi bi-star" data-rating="2"></i>
                        <i class="bi bi-star" data-rating="3"></i>
                        <i class="bi bi-star" data-rating="4"></i>
                        <i class="bi bi-star" data-rating="5"></i>
                    </div>
                    <input type="hidden" id="ratingValue" value="0">
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Nhận xét của bạn <span class="text-danger">*</span></label>
                    <textarea 
                        class="form-control" 
                        id="reviewComment" 
                        rows="4" 
                        placeholder="Chia sẻ trải nghiệm của bạn về sản phẩm (10-200 ký tự)"
                        minlength="10"
                        maxlength="200"
                    ></textarea>
                    <small class="text-muted">
                        <span id="charCount">0</span>/200 ký tự
                    </small>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Thêm ảnh (tùy chọn)</label>
                    <input 
                        type="file" 
                        class="form-control" 
                        id="reviewImages" 
                        accept="image/jpeg,image/jpg,image/png"
                        multiple
                    >
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        Tối đa 3 ảnh, mỗi ảnh max 2MB (JPG, PNG)
                    </small>
                    <div id="imagePreview" class="mt-2 d-flex gap-2 flex-wrap"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
                <button type="button" class="btn btn-dark" id="submitReview">
                    <i class="bi bi-send me-2"></i>Gửi đánh giá
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.order-detail-page-modern {
    background: #fafafa;
    min-height: 100vh;
    padding-bottom: 40px;
}

/* Breadcrumb */
.breadcrumb-custom-modern {
    display: flex;
    gap: 8px;
    padding: 12px 0;
    margin: 0;
    list-style: none;
}

.breadcrumb-item-modern {
    display: flex;
    align-items: center;
    font-size: 14px;
}

.breadcrumb-item-modern::after {
    content: '›';
    margin: 0 8px;
    color: #999;
}

.breadcrumb-item-modern:last-child::after {
    display: none;
}

.breadcrumb-custom-modern a {
    color: #1a1a1a;
    text-decoration: none;
    transition: color 0.2s;
}

.breadcrumb-custom-modern a:hover {
    color: #000;
}

.breadcrumb-item-modern.active {
    color: #666;
}

/* Header Card */
.detail-header-card-modern {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 2px solid var(--color-border);
}

.header-gradient-modern {
    background: #ffffff;
    padding: 32px;
    color: rgb(0, 0, 0);
}

.header-icon-detail {
    width: 56px;
    height: 56px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.header-gradient-modern h4 {
    margin: 0;
    font-weight: 700;
    font-size: 24px;
    font-family: 'Lora', serif;
}

.order-meta-detail {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: rgba(0, 0, 0, 0.8);
}

.order-code-detail {
    font-weight: 600;
    letter-spacing: 0.5px;
}

.separator-detail {
    opacity: 0.5;
}

.status-badge-large-modern {
    padding: 5px 10px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 12px;
    border: 2px solid;
    background: white !important;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.status-badge-large-modern i {
    font-size: 23px;
}

.status-label-large {
    font-weight: 700;
    font-size: 16px;
    color: inherit;
}

.status-desc-large {
    font-size: 12px;
    color: inherit;
    margin-top: 4px;
    opacity: 0.8;
}

/* Status badge colors - Nổi bật */
.status-badge-large-modern[style*="#E6F7ED"] {
    color: #059669 !important;
    border-color: #059669 !important;
}

.status-badge-large-modern[style*="#FFF9E6"] {
    color: #d97706 !important;
    border-color: #d97706 !important;
}

.status-badge-large-modern[style*="#E6F4FF"] {
    color: #0284c7 !important;
    border-color: #0284c7 !important;
}

.status-badge-large-modern[style*="#F0E6FF"] {
    color: #7c3aed !important;
    border-color: #7c3aed !important;
}

.status-badge-large-modern[style*="#F5F5F5"] {
    color: #6b7280 !important;
    border-color: #6b7280 !important;
}

/* Card Styles */
.timeline-card-modern,
.products-card-modern,
.summary-card-modern,
.info-card-modern {
    background: white;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    overflow: hidden;
    border: 2px solid var(--color-border);
}

.card-header-custom-modern {
    padding: 20px 24px;
    background: #fafafa;
    border-bottom: 2px solid var(--color-border);
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 600;
    font-size: 16px;
    color: #1a1a1a;
}

.card-header-custom-modern i {
    font-size: 20px;
}

.card-body-custom-modern {
    padding: 24px;
}

/* Timeline */
.modern-timeline-progress {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    position: relative;
}

.modern-timeline-progress::before {
    content: '';
    position: absolute;
    top: 24px;
    left: 48px;
    right: 48px;
    height: 2px;
    background: #e0e0e0;
    z-index: 0;
}

.timeline-step-modern {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    position: relative;
    z-index: 1;
}

.step-icon-modern {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: white;
    border: 3px solid #e0e0e0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    color: #999;
    transition: all 0.3s;
    margin-bottom: 12px;
}

.timeline-step-modern.active .step-icon-modern {
    background: #1a1a1a;
    border-color: #1a1a1a;
    color: white;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.step-title-modern {
    font-weight: 600;
    font-size: 14px;
    color: #1a1a1a;
    margin-bottom: 4px;
}

.step-time-modern {
    font-size: 12px;
    color: #999;
}

.cancelled-alert-modern {
    margin-top: 24px;
    padding: 16px;
    background: #fff5f5;
    border: 2px solid #fecaca;
    border-radius: 8px;
    display: flex;
    gap: 12px;
    color: #dc2626;
}

.cancelled-alert-modern i {
    font-size: 24px;
    flex-shrink: 0;
}

.cancelled-time,
.cancelled-reason {
    font-size: 13px;
    margin-top: 4px;
}

/* Products */
.product-item-detail {
    display: flex;
    gap: 16px;
    padding: 20px 0;
}

.product-item-detail:first-child {
    padding-top: 0;
}

.product-image-detail img {
    width: 100px;
    height: 100px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid var(--color-border);
}

.no-image-detail {
    width: 100px;
    height: 100px;
    background: #f5f5f5;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 32px;
    border: 2px solid var(--color-border);
}

.product-info-detail {
    flex: 1;
    min-width: 0;
}

.product-name-detail {
    font-size: 16px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 10px;
}

.product-variants-detail {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.variant-tag-detail {
    padding: 6px 12px;
    background: #f5f5f5;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
    color: #666;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border: 1px solid #e0e0e0;
}

.color-dot {
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.2);
}

.product-pricing-detail {
    text-align: right;
    flex-shrink: 0;
}

.unit-price-detail {
    font-size: 14px;
    color: #999;
    margin-bottom: 8px;
}

.total-price-detail {
    font-size: 18px;
    font-weight: 700;
    color: #1a1a1a;
}

/* Summary */
.summary-row-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    font-size: 15px;
}

.summary-divider-modern {
    height: 2px;
    background: var(--color-border);
    margin: 16px 0;
}

.summary-total-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px 0;
    font-size: 18px;
}

.summary-total-modern strong {
    font-size: 24px;
    color: #1a1a1a;
}

.payment-badge-modern {
    margin-top: 16px;
    padding: 16px;
    background: #f5f5f5;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 500;
    color: #666;
    border: 1px solid #e0e0e0;
}

.payment-badge-modern i {
    font-size: 20px;
    color: #10b981;
}

/* Info Card */
.info-row-modern {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 0;
    font-size: 14px;
}

.info-row-modern i {
    color: #1a1a1a;
    font-size: 16px;
    margin-top: 2px;
    flex-shrink: 0;
}

.info-divider-modern {
    height: 2px;
    background: var(--color-border);
    margin: 12px 0;
}

/* Actions */
.action-buttons-modern {
    display: grid;
    gap: 12px;
}

.btn-action-modern {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 24px;
    border-radius: 8px;
    border: 2px solid;
    font-weight: 600;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.btn-secondary-modern {
    background: white;
    color: #1a1a1a;
    border-color: var(--color-border);
}

.btn-secondary-modern:hover {
    background: #f5f5f5;
    border-color: #1a1a1a;
    color: #1a1a1a;
}

.btn-danger-modern {
    background: #dc2626;
    color: white;
    border-color: #dc2626;
}

.btn-danger-modern:hover {
    background: #b91c1c;
    border-color: #b91c1c;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
}

.alert-info-box-modern {
    padding: 16px;
    background: #f0f9ff;
    border: 2px solid #bfdbfe;
    border-radius: 8px;
    display: flex;
    gap: 12px;
    font-size: 14px;
    color: #1e40af;
}

.alert-info-box-modern i {
    font-size: 20px;
    flex-shrink: 0;
}

.sticky-top {
    top: 24px;
}

/* Star rating */
.star-rating {
    display: flex;
    gap: 8px;
    font-size: 2rem;
}

.star-rating i {
    cursor: pointer;
    color: #ddd;
    transition: color 0.2s ease;
}

.star-rating i:hover,
.star-rating i.active {
    color: #ffc107;
}

/* Image preview */
#imagePreview {
    min-height: 0;
}

#imagePreview img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #ddd;
    transition: transform 0.2s ease;
}

#imagePreview img:hover {
    transform: scale(1.05);
    border-color: #1a1a1a;
}

/* Review button */
.review-btn {
    transition: all 0.3s ease;
    border: 2px solid #1a1a1a;
}

.review-btn:hover {
    background: #1a1a1a;
    color: white;
    transform: translateY(-2px);
}

/* Responsive */
@media (max-width: 992px) {
    .header-gradient-modern {
        padding: 24px;
    }
    
    .modern-timeline-progress {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .modern-timeline-progress::before {
        left: 24px;
        right: auto;
        top: 0;
        bottom: 0;
        width: 2px;
        height: auto;
    }
    
    .timeline-step-modern {
        flex-direction: row;
        align-items: center;
        text-align: left;
    }
    
    .step-icon-modern {
        margin-bottom: 0;
        margin-right: 16px;
    }
    
    .sticky-top {
        position: relative !important;
        top: 0 !important;
    }
}

@media (max-width: 576px) {
    .product-item-detail {
        flex-wrap: wrap;
    }
    
    .product-pricing-detail {
        width: 100%;
        text-align: left;
        margin-top: 12px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Cancel order
    const cancelBtn = document.getElementById('cancelOrderBtn');
    
    if (cancelBtn) {
        cancelBtn.addEventListener('click', function() {
            const orderId = this.dataset.orderId;
            
            if (!confirm('Bạn có chắc chắn muốn hủy đơn hàng này?')) {
                return;
            }
            
            this.disabled = true;
            const originalHtml = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
            
            fetch(`/orders/${orderId}/cancel`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('✅ ' + data.message);
                    window.location.href = '{{ route("orders.index") }}';
                } else {
                    alert('❌ ' + (data.message || 'Có lỗi xảy ra'));
                    this.disabled = false;
                    this.innerHTML = originalHtml;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('❌ Có lỗi xảy ra, vui lòng thử lại');
                this.disabled = false;
                this.innerHTML = originalHtml;
            });
        });
    }
    
    // Review modal
    const reviewModal = new bootstrap.Modal(document.getElementById('reviewModal'));
    let currentOrderId, currentProductId;
    let selectedFiles = [];
    
    // Open modal
    document.querySelectorAll('.review-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            currentOrderId = this.dataset.orderId;
            currentProductId = this.dataset.productId;
            document.getElementById('reviewProductName').textContent = this.dataset.productName;
            
            // Reset form
            document.getElementById('ratingValue').value = 0;
            document.getElementById('reviewComment').value = '';
            document.getElementById('reviewImages').value = '';
            document.getElementById('imagePreview').innerHTML = '';
            document.getElementById('charCount').textContent = '0';
            selectedFiles = [];
            
            document.querySelectorAll('.star-rating i').forEach(star => {
                star.classList.remove('active');
            });
            
            reviewModal.show();
        });
    });
    
    // Star rating
    const stars = document.querySelectorAll('.star-rating i');
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            document.getElementById('ratingValue').value = rating;
            
            stars.forEach(s => s.classList.remove('active'));
            for (let i = 0; i < rating; i++) {
                stars[i].classList.add('active');
            }
        });
        
        star.addEventListener('mouseenter', function() {
            const rating = this.dataset.rating;
            stars.forEach((s, idx) => {
                if (idx < rating) {
                    s.style.color = '#ffc107';
                } else {
                    s.style.color = '#ddd';
                }
            });
        });
        
        star.addEventListener('mouseleave', function() {
            const currentRating = document.getElementById('ratingValue').value;
            stars.forEach((s, idx) => {
                if (idx < currentRating) {
                    s.style.color = '#ffc107';
                } else {
                    s.style.color = '#ddd';
                }
            });
        });
    });
    
    // Character count
    document.getElementById('reviewComment').addEventListener('input', function() {
        document.getElementById('charCount').textContent = this.value.length;
    });
    
    // Image upload
    document.getElementById('reviewImages').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        
        if (files.length > 3) {
            alert('⚠️ Chỉ được chọn tối đa 3 ảnh');
            this.value = '';
            document.getElementById('imagePreview').innerHTML = '';
            return;
        }
        
        for (let file of files) {
            if (file.size > 2 * 1024 * 1024) {
                alert(`⚠️ Ảnh "${file.name}" vượt quá 2MB`);
                this.value = '';
                document.getElementById('imagePreview').innerHTML = '';
                return;
            }
        }
        
        selectedFiles = files;
        
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                preview.appendChild(img);
            };
            reader.readAsDataURL(file);
        });
    });
    
    // Submit review
    document.getElementById('submitReview').addEventListener('click', function() {
        const rating = document.getElementById('ratingValue').value;
        const comment = document.getElementById('reviewComment').value.trim();
        
        if (rating == 0) {
            alert('⚠️ Vui lòng chọn số sao đánh giá');
            return;
        }
        
        if (comment.length < 10) {
            alert('⚠️ Nhận xét phải có ít nhất 10 ký tự');
            return;
        }
        
        if (comment.length > 200) {
            alert('⚠️ Nhận xét không được vượt quá 200 ký tự');
            return;
        }
        
        this.disabled = true;
        const originalHTML = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang gửi...';
        
        const formData = new FormData();
        formData.append('order_id', currentOrderId);
        formData.append('product_id', currentProductId);
        formData.append('rating', rating);
        formData.append('comment', comment);
        
        selectedFiles.forEach((file, index) => {
            formData.append(`images[${index}]`, file);
        });
        
        fetch('/reviews', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.message);
                reviewModal.hide();
                location.reload();
            } else {
                alert('❌ ' + data.message);
                this.disabled = false;
                this.innerHTML = originalHTML;
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ Có lỗi xảy ra, vui lòng thử lại');
            this.disabled = false;
            this.innerHTML = originalHTML;
        });
    });
});
</script>
@endpush

@endsection