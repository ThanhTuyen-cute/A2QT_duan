@php
    use App\Helpers\ProductHelper;
    use Carbon\Carbon;
    
    $statusConfig = [
        'pending' => [
            'label' => 'Chờ xác nhận', 
            'color' => 'warning', 
            'icon' => 'bi-clock-history',
            'desc' => 'Đơn hàng đang chờ shop xác nhận',
            'bg' => '#FFF9E6',
            'text' => '#9A6B00'
        ],
        'processing' => [
            'label' => 'Đang xử lý', 
            'color' => 'info', 
            'icon' => 'bi-gear',
            'desc' => 'Shop đang chuẩn bị hàng',
            'bg' => '#E6F4FF',
            'text' => '#0050B3'
        ],
        'shipping' => [
            'label' => 'Đang giao hàng', 
            'color' => 'primary', 
            'icon' => 'bi-truck',
            'desc' => 'Đơn hàng đang được giao đến bạn',
            'bg' => '#F0E6FF',
            'text' => '#5B21B6'
        ],
        'completed' => [
            'label' => 'Hoàn thành', 
            'color' => 'success', 
            'icon' => 'bi-check-circle',
            'desc' => 'Đơn hàng đã được giao thành công',
            'bg' => '#E6F7ED',
            'text' => '#006D32'
        ],
        'cancelled' => [
            'label' => 'Đã hủy', 
            'color' => 'secondary', 
            'icon' => 'bi-x-circle',
            'desc' => 'Đơn hàng đã bị hủy',
            'bg' => '#F5F5F5',
            'text' => '#666666'
        ]
    ];
    
    $status = $statusConfig[$order->status] ?? $statusConfig['pending'];
    $orderDate = Carbon::parse($order->created_at)->timezone('Asia/Ho_Chi_Minh');
@endphp

<a href="{{ route('orders.show', $order->id) }}" class="text-decoration-none order-link">
    <div class="order-card-modern mb-4">
        {{-- Header --}}
        <div class="order-header-modern">
            <div class="d-flex justify-content-between align-items-start">
                <div class="order-info-modern">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <div class="order-icon-modern">
                            <i class="bi bi-receipt-cutoff"></i>
                        </div>
                        <div>
                            <h6 class="order-number-modern mb-1">{{ $order->order_number }}</h6>
                            <small class="order-date-modern">
                                <i class="bi bi-calendar3 me-1"></i>{{ $orderDate->format('d/m/Y • H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
                <div class="order-status-badge-modern" style="background: {{ $status['bg'] }}; color: {{ $status['text'] }}">
                    <i class="{{ $status['icon'] }} me-1"></i>
                    <span>{{ $status['label'] }}</span>
                </div>
            </div>
        </div>
        
        {{-- Body --}}
        <div class="order-body-modern">
            {{-- Sản phẩm --}}
            @foreach($order->orderItems->take(2) as $item)
                <div class="order-item-modern {{ !$loop->last || $order->orderItems->count() > 2 ? 'border-bottom' : '' }}">
                    <div class="item-image-modern">
                        @if($item->product)
                            <img src="{{ ProductHelper::getImageUrl($item->product) }}" 
                                 alt="{{ $item->product_name }}">
                        @else
                            <div class="no-image-modern">
                                <i class="bi bi-image"></i>
                            </div>
                        @endif
                    </div>
                    
                    <div class="item-details-modern">
                        <h6 class="item-name-modern">{{ $item->product_name }}</h6>
                        <div class="item-variants-modern">
                            @if($item->color)
                                <span class="variant-badge-modern">
                                    <span class="color-dot" style="background: {{ ProductHelper::getColorHex($item->color) }}"></span>
                                    {{ $item->color }}
                                </span>
                            @endif
                            @if($item->size)
                                <span class="variant-badge-modern">{{ $item->size }}</span>
                            @endif
                            <span class="variant-badge-modern">×{{ $item->quantity }}</span>
                        </div>
                    </div>
                    
                    <div class="item-price-modern">
                        <div class="price-value-modern">{{ ProductHelper::formatPrice($item->price) }}</div>
                        <div class="total-value-modern">{{ ProductHelper::formatPrice($item->total) }}</div>
                    </div>
                </div>
            @endforeach
            
            @if($order->orderItems->count() > 2)
                <div class="more-items-modern">
                    <i class="bi bi-three-dots"></i>
                    Còn {{ $order->orderItems->count() - 2 }} sản phẩm khác
                </div>
            @endif
        </div>
        
        {{-- Footer --}}
        <div class="order-footer-modern">
            <div class="payment-method-modern">
                <i class="bi bi-cash-coin me-2"></i>
                <span>Thanh toán khi nhận hàng</span>
            </div>
            <div class="order-total-modern">
                <span class="total-label-modern">Tổng thanh toán</span>
                <span class="total-amount-modern">{{ ProductHelper::formatPrice($order->total_amount) }}</span>
            </div>
        </div>
    </div>
</a>

<style>
.order-link {
    display: block;
    color: inherit;
}

.order-card-modern {
    background: white;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid var(--color-border);
    transition: all 0.3s ease;
}

.order-card-modern:hover {
    transform: translateY(-4px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    border-color: #333;
}

/* Header */
.order-header-modern {
    background: #ffffff;
    padding: 20px 24px;
    color: rgb(0, 0, 0);
}

.order-icon-modern {
    width: 48px;
    height: 48px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.order-number-modern {
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 0.5px;
    color: rgb(0, 0, 0);
    margin: 0;
}

.order-date-modern {
    color: rgba(0, 0, 0, 0.7);
    font-size: 13px;
}

.order-status-badge-modern {
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    border: 2px solid;
    letter-spacing: 0.3px;
}

/* Status badge colors - Nổi bật hơn */
.order-status-badge-modern[style*="#E6F7ED"] {
    background: white !important;
    color: #059669 !important;
    border-color: #059669 !important;
    box-shadow: 0 2px 8px rgba(5, 150, 105, 0.15);
}

.order-status-badge-modern[style*="#FFF9E6"] {
    background: white !important;
    color: #d97706 !important;
    border-color: #d97706 !important;
    box-shadow: 0 2px 8px rgba(217, 119, 6, 0.15);
}

.order-status-badge-modern[style*="#E6F4FF"] {
    background: white !important;
    color: #0284c7 !important;
    border-color: #0284c7 !important;
    box-shadow: 0 2px 8px rgba(2, 132, 199, 0.15);
}

.order-status-badge-modern[style*="#F0E6FF"] {
    background: white !important;
    color: #7c3aed !important;
    border-color: #7c3aed !important;
    box-shadow: 0 2px 8px rgba(124, 58, 237, 0.15);
}

.order-status-badge-modern[style*="#F5F5F5"] {
    background: white !important;
    color: #6b7280 !important;
    border-color: #6b7280 !important;
    box-shadow: 0 2px 8px rgba(107, 114, 128, 0.15);
}

/* Body */
.order-body-modern {
    padding: 24px;
}

.order-item-modern {
    display: flex;
    gap: 16px;
    padding: 16px 0;
}

.order-item-modern:first-child {
    padding-top: 0;
}

.item-image-modern {
    flex-shrink: 0;
}

.item-image-modern img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid var(--color-border);
}

.no-image-modern {
    width: 80px;
    height: 80px;
    background: #f5f5f5;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #999;
    font-size: 24px;
    border: 2px solid var(--color-border);
}

.item-details-modern {
    flex: 1;
    min-width: 0;
}

.item-name-modern {
    font-size: 15px;
    font-weight: 600;
    color: #1a1a1a;
    margin-bottom: 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.item-variants-modern {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
}

.variant-badge-modern {
    padding: 4px 10px;
    background: #f5f5f5;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
    color: #666;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    border: 1px solid #e0e0e0;
}

.color-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 1px solid rgba(0,0,0,0.2);
}

.item-price-modern {
    text-align: right;
    flex-shrink: 0;
}

.price-value-modern {
    font-size: 13px;
    color: #999;
    text-decoration: line-through;
    margin-bottom: 4px;
}

.total-value-modern {
    font-size: 16px;
    font-weight: 700;
    color: #1a1a1a;
}

.more-items-modern {
    text-align: center;
    padding: 16px 0 0;
    color: #999;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
}

/* Footer */
.order-footer-modern {
    background: #fafafa;
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 2px solid var(--color-border);
}

.payment-method-modern {
    display: flex;
    align-items: center;
    color: #666;
    font-size: 14px;
}

.payment-method-modern i {
    color: #10b981;
    font-size: 18px;
}

.order-total-modern {
    text-align: right;
}

.total-label-modern {
    display: block;
    font-size: 13px;
    color: #999;
    margin-bottom: 4px;
}

.total-amount-modern {
    font-size: 20px;
    font-weight: 700;
    color: #1a1a1a;
    letter-spacing: -0.5px;
}

/* Responsive */
@media (max-width: 768px) {
    .order-header-modern {
        padding: 16px;
    }
    
    .order-body-modern {
        padding: 16px;
    }
    
    .order-item-modern {
        flex-wrap: wrap;
    }
    
    .item-price-modern {
        width: 100%;
        text-align: left;
        margin-top: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .order-footer-modern {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
        padding: 16px;
    }
    
    .order-total-modern {
        width: 100%;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    .total-label-modern {
        margin-bottom: 0;
    }
}
</style>