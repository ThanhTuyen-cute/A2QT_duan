@extends('app')

@section('content')

<div class="orders-page-modern">
    <div class="container py-5">
        {{-- Page Header --}}
        <div class="page-header-modern mb-5">
            <div class="header-content-modern">
                <div class="header-icon-modern">
                    <i class="bi bi-bag-check"></i>
                </div>
                <div>
                    <h2 class="page-title-modern mb-2">Đơn hàng của tôi</h2>
                    <p class="page-subtitle-modern">Quản lý và theo dõi tất cả đơn hàng của bạn</p>
                </div>
            </div>
            @if(!$orders->isEmpty())
                <div class="total-orders-modern">
                    <span class="total-number-modern">{{ $orders->count() }}</span>
                    <span class="total-label-modern">Đơn hàng</span>
                </div>
            @endif
        </div>

        @if($orders->isEmpty())
            {{-- Empty State --}}
            <div class="empty-state-modern">
                <div class="empty-icon-modern">
                    <i class="bi bi-inbox"></i>
                </div>
                <h4 class="empty-title-modern">Chưa có đơn hàng nào</h4>
                <p class="empty-text-modern">Hãy khám phá và mua sắm những sản phẩm tuyệt vời ngay hôm nay!</p>
                <a href="{{ route('home') }}" class="btn-start-shopping-modern">
                    <i class="bi bi-shop me-2"></i>
                    <span>Bắt đầu mua sắm</span>
                </a>
            </div>
        @else
            {{-- Status Tabs --}}
            <div class="status-tabs-wrapper-modern mb-4">
                <div class="status-tabs-modern" role="tablist">
                    <button class="status-tab-modern active" data-bs-toggle="pill" data-bs-target="#all">
                        <span class="tab-label-modern">Tất cả</span>
                        <span class="tab-badge-modern">{{ $orders->count() }}</span>
                    </button>
                    <button class="status-tab-modern" data-bs-toggle="pill" data-bs-target="#pending">
                        <span class="tab-icon-modern"><i class="bi bi-clock-history"></i></span>
                        <span class="tab-label-modern">Chờ xác nhận</span>
                        <span class="tab-badge-modern">{{ $orders->where('status', 'pending')->count() }}</span>
                    </button>
                    <button class="status-tab-modern" data-bs-toggle="pill" data-bs-target="#processing">
                        <span class="tab-icon-modern"><i class="bi bi-gear"></i></span>
                        <span class="tab-label-modern">Đang xử lý</span>
                        <span class="tab-badge-modern">{{ $orders->where('status', 'processing')->count() }}</span>
                    </button>
                    <button class="status-tab-modern" data-bs-toggle="pill" data-bs-target="#shipping">
                        <span class="tab-icon-modern"><i class="bi bi-truck"></i></span>
                        <span class="tab-label-modern">Đang giao</span>
                        <span class="tab-badge-modern">{{ $orders->where('status', 'shipping')->count() }}</span>
                    </button>
                    <button class="status-tab-modern" data-bs-toggle="pill" data-bs-target="#completed">
                        <span class="tab-icon-modern"><i class="bi bi-check-circle"></i></span>
                        <span class="tab-label-modern">Hoàn thành</span>
                        <span class="tab-badge-modern">{{ $orders->where('status', 'completed')->count() }}</span>
                    </button>
                    <button class="status-tab-modern" data-bs-toggle="pill" data-bs-target="#cancelled">
                        <span class="tab-icon-modern"><i class="bi bi-x-circle"></i></span>
                        <span class="tab-label-modern">Đã hủy</span>
                        <span class="tab-badge-modern">{{ $orders->where('status', 'cancelled')->count() }}</span>
                    </button>
                </div>
            </div>

            {{-- Tab Content --}}
            <div class="tab-content">
                {{-- Tab Tất cả --}}
                <div class="tab-pane fade show active" id="all">
                    @foreach($orders as $order)
                        @include('components.order_list', ['order' => $order])
                    @endforeach
                </div>

                {{-- Tab Chờ xác nhận --}}
                <div class="tab-pane fade" id="pending">
                    @forelse($orders->where('status', 'pending') as $order)
                        @include('components.order_list', ['order' => $order])
                    @empty
                        <div class="empty-tab-state-modern">
                            <i class="bi bi-clock-history"></i>
                            <p>Không có đơn hàng chờ xác nhận</p>
                        </div>
                    @endforelse
                </div>

                {{-- Tab Đang xử lý --}}
                <div class="tab-pane fade" id="processing">
                    @forelse($orders->where('status', 'processing') as $order)
                        @include('components.order_list', ['order' => $order])
                    @empty
                        <div class="empty-tab-state-modern">
                            <i class="bi bi-gear"></i>
                            <p>Không có đơn hàng đang xử lý</p>
                        </div>
                    @endforelse
                </div>

                {{-- Tab Đang giao --}}
                <div class="tab-pane fade" id="shipping">
                    @forelse($orders->where('status', 'shipping') as $order)
                        @include('components.order_list', ['order' => $order])
                    @empty
                        <div class="empty-tab-state-modern">
                            <i class="bi bi-truck"></i>
                            <p>Không có đơn hàng đang giao</p>
                        </div>
                    @endforelse
                </div>

                {{-- Tab Hoàn thành --}}
                <div class="tab-pane fade" id="completed">
                    @forelse($orders->where('status', 'completed') as $order)
                        @include('components.order_list', ['order' => $order])
                    @empty
                        <div class="empty-tab-state-modern">
                            <i class="bi bi-check-circle"></i>
                            <p>Không có đơn hàng hoàn thành</p>
                        </div>
                    @endforelse
                </div>

                {{-- Tab Đã hủy --}}
                <div class="tab-pane fade" id="cancelled">
                    @forelse($orders->where('status', 'cancelled') as $order)
                        @include('components.order_list', ['order' => $order])
                    @empty
                        <div class="empty-tab-state-modern">
                            <i class="bi bi-x-circle"></i>
                            <p>Không có đơn hàng đã hủy</p>
                        </div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</div>

<style>
.orders-page-modern {
    background: #fafafa;
    min-height: 100vh;
}

/* Page Header */
.page-header-modern {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 24px;
}

.header-content-modern {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header-icon-modern {
    width: 72px;
    height: 72px;
    background: #1a1a1a;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 36px;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

.page-title-modern {
    font-size: 32px;
    font-weight: 700;
    color: #1a1a1a;
    margin: 0;
    font-family: 'Lora', serif;
}

.page-subtitle-modern {
    font-size: 16px;
    color: #666;
    margin: 0;
}

.total-orders-modern {
    background: white;
    padding: 20px 32px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 2px solid var(--color-border);
}

.total-number-modern {
    display: block;
    font-size: 32px;
    font-weight: 700;
    color: #1a1a1a;
    line-height: 1;
    margin-bottom: 8px;
}

.total-label-modern {
    font-size: 14px;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

/* Empty State */
.empty-state-modern {
    background: white;
    border-radius: 12px;
    padding: 80px 40px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 2px solid var(--color-border);
}

.empty-icon-modern {
    width: 120px;
    height: 120px;
    margin: 0 auto 32px;
    background: #f5f5f5;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 64px;
    color: #999;
    border: 3px solid #e0e0e0;
}

.empty-title-modern {
    font-size: 28px;
    font-weight: 700;
    color: #1a1a1a;
    margin-bottom: 16px;
    font-family: 'Lora', serif;
}

.empty-text-modern {
    font-size: 16px;
    color: #666;
    margin-bottom: 32px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

.btn-start-shopping-modern {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 16px 40px;
    background: #1a1a1a;
    color: white;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 16px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
}

.btn-start-shopping-modern:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
    color: white;
    background: #000;
}

.btn-start-shopping-modern i {
    font-size: 20px;
}

/* Status Tabs */
.status-tabs-wrapper-modern {
    background: white;
    border-radius: 12px;
    padding: 8px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    overflow-x: auto;
    border: 2px solid var(--color-border);
}

.status-tabs-modern {
    display: flex;
    gap: 8px;
    min-width: max-content;
}

.status-tab-modern {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 14px 20px;
    background: transparent;
    border: 2px solid transparent;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
    white-space: nowrap;
    font-size: 15px;
    font-weight: 500;
    color: #666;
}

.status-tab-modern:hover {
    background: #f5f5f5;
    border-color: #e0e0e0;
}

.status-tab-modern.active {
    background: #1a1a1a;
    color: white;
    font-weight: 600;
    border-color: #1a1a1a;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.tab-icon-modern {
    font-size: 18px;
    display: flex;
    align-items: center;
}

.tab-label-modern {
    font-size: 15px;
}

.tab-badge-modern {
    min-width: 24px;
    height: 24px;
    padding: 0 8px;
    background: rgba(0,0,0,0.08);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
}

.status-tab-modern.active .tab-badge-modern {
    background: rgba(255,255,255,0.2);
}

/* Empty Tab State */
.empty-tab-state-modern {
    background: white;
    border-radius: 12px;
    padding: 80px 40px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(0,0,0,0.08);
    border: 2px solid var(--color-border);
}

.empty-tab-state-modern i {
    font-size: 64px;
    color: #999;
    margin-bottom: 20px;
    opacity: 0.5;
}

.empty-tab-state-modern p {
    font-size: 16px;
    color: #666;
    margin: 0;
}

/* Responsive */
@media (max-width: 992px) {
    .page-title-modern {
        font-size: 28px;
    }
    
    .header-icon-modern {
        width: 60px;
        height: 60px;
        font-size: 30px;
    }
    
    .status-tabs-wrapper-modern {
        overflow-x: scroll;
        -webkit-overflow-scrolling: touch;
    }
    
    .status-tabs-wrapper-modern::-webkit-scrollbar {
        display: none;
    }
}

@media (max-width: 768px) {
    .page-header-modern {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .total-orders-modern {
        width: 100%;
    }
    
    .empty-state-modern {
        padding: 60px 24px;
    }
    
    .empty-icon-modern {
        width: 100px;
        height: 100px;
        font-size: 48px;
    }
    
    .empty-title-modern {
        font-size: 24px;
    }
    
    .status-tab-modern {
        padding: 12px 16px;
    }
    
    .tab-label-modern {
        font-size: 14px;
    }
}

@media (max-width: 576px) {
    .header-content-modern {
        flex-direction: column;
        align-items: flex-start;
        gap: 16px;
    }
    
    .page-title-modern {
        font-size: 24px;
    }
    
    .page-subtitle-modern {
        font-size: 14px;
    }
}
</style>

@endsection