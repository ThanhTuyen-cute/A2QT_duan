@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
    use Carbon\Carbon;
@endphp

{{-- Import Font Lora --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');
    body { font-family: 'Lora', serif; }
</style>

<div class="dashboard-wrapper">
    
    {{-- 1. TOP BAR: THỐNG KÊ --}}
    <div class="header-brutal sticky-top bg-white">
        <div class="container py-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-4 border-end border-dark">
                    <div class="d-flex flex-column">
                        <span class="text-uppercase fw-bold text-muted small" style="letter-spacing: 2px;">Tổng doanh thu</span>
                        <div class="d-flex align-items-baseline">
                            <h1 class="display-4 fw-bold mb-0" style="color: var(--color-brand);">
                                {{ number_format($stats['total_revenue'] / 1000000, 1) }}M
                            </h1>
                            <span class="ms-2 fs-5 text-muted">VNĐ</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row text-center">
                        <div class="col-3">
                            <h3 class="fw-bold mb-0">{{ $stats['pending'] }}</h3>
                            <small class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Chờ xác nhận</small>
                        </div>
                        <div class="col-3 border-start">
                            <h3 class="fw-bold mb-0">{{ $stats['processing'] }}</h3>
                            <small class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Đang xử lý</small>
                        </div>
                        <div class="col-3 border-start">
                            <h3 class="fw-bold mb-0">{{ $stats['shipping'] }}</h3>
                            <small class="text-uppercase fw-bold text-muted" style="font-size: 0.7rem;">Đang giao</small>
                        </div>
                        <div class="col-3 border-start">
                            <h3 class="fw-bold mb-0 text-success">{{ $stats['completed'] }}</h3>
                            <small class="text-uppercase fw-bold text-success" style="font-size: 0.7rem;">Hoàn thành</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mt-5">
        {{-- 2. NAV TABS --}}
        <div class="d-flex justify-content-center mb-5">
            <div class="tab-container shadow-sm">
                <button class="btn btn-tab active" onclick="switchTab('orders')">
                    <i class="bi bi-receipt me-2"></i>Đơn hàng
                </button>
                <a href="{{ route('admin.products.create') }}" class="btn btn-tab text-decoration-none">
                    <i class="bi bi-plus-circle me-2"></i>Thêm SP
                </a>
                <button class="btn btn-tab" onclick="switchTab('list-product')">
                    <i class="bi bi-box-seam me-2"></i>Quản Lý SP
                </button>
            </div>
        </div>

        {{-- TAB 1: ĐƠN HÀNG --}}
        <div id="tab-orders" class="tab-section fade-in">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold text-uppercase mb-0">Danh sách đơn hàng</h4>
                <div class="dropdown">
                    <button class="btn btn-outline-dark btn-sm dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown">
                        Lọc trạng thái: {{ $filterStatus == 'all' ? 'Tất cả' : ucfirst($filterStatus) }}
                    </button>
                    <ul class="dropdown-menu shadow border-dark">
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard', ['status' => 'all']) }}">Tất cả</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard', ['status' => 'pending']) }}">Chờ xác nhận</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard', ['status' => 'processing']) }}">Đang xử lý</a></li>
                    </ul>
                </div>
            </div>
            <div class="card brutal-card shadow-sm">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light header-brutal-bottom">
                            <tr class="text-uppercase small fw-bold text-muted">
                                <th class="ps-4 py-3">Mã đơn</th>
                                <th class="py-3">Khách hàng</th>
                                <th class="py-3">Ngày đặt</th>
                                <th class="text-end py-3">Tổng tiền</th>
                                <th class="text-center py-3">Trạng thái</th>
                                <th class="text-end pe-4 py-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td class="ps-4 fw-bold font-monospace">
                                        <a href="{{ route('admin.orders.detail', $order->id) }}" class="text-dark text-decoration-none">#{{ $order->order_number }}</a>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $order->customer_name }}</span>
                                            <span class="text-muted small">{{ $order->customer_phone }}</span>
                                        </div>
                                    </td>
                                    <td class="small text-muted">{{ Carbon::parse($order->created_at)->format('d/m/Y') }}</td>
                                    <td class="text-end fw-bold">{{ ProductHelper::formatPrice($order->total_amount) }}</td>
                                    <td class="text-center">
                                        <span class="badge rounded-0 px-2 py-1 bg-light text-dark border border-dark">{{ $order->status }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.orders.detail', $order->id) }}" class="btn btn-sm btn-dark rounded-1">Chi tiết</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center py-5 text-muted">Chưa có đơn hàng nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="card-footer bg-white border-top border-dark">
                    {{ $orders->appends(['status' => $filterStatus])->links() }}
                </div>
            </div>
        </div>

        {{-- TAB 2: BỎ LUÔN (vì giờ redirect sang create) --}}

        {{-- TAB 3: PRODUCT LIST --}}
        <div id="tab-list-product" class="tab-section d-none fade-in">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-uppercase mb-0">Quản lý sản phẩm</h4>
                <a href="{{ route('admin.products.manage') }}" class="btn btn-dark rounded-0 fw-bold">
                    <i class="bi bi-grid-3x3-gap me-2"></i>XEM TẤT CẢ
                </a>
            </div>
            
            <div class="alert alert-info border-2 border-dark rounded-0">
                <i class="bi bi-info-circle-fill me-2"></i>
                Nhấn vào nút "XEM TẤT CẢ" để quản lý, ẩn/hiện và xóa sản phẩm
            </div>
        </div>
    </div>
</div>

{{-- BỎ MODAL - Không cần nữa vì dùng trang riêng --}}

<style>
/* CSS DASHBOARD */
.dashboard-wrapper { background-color: #f4f5f7; min-height: 100vh; padding-bottom: 50px; }
.header-brutal { border-bottom: 2px solid #000; z-index: 100; }
.header-brutal-bottom { border-bottom: 2px solid #000; }
.brutal-card { border: 2px solid #000; }
.tab-container { padding: 0.25rem; background-color: white; border: 2px solid #000; border-radius: 50rem; display: inline-flex; }
.btn-tab { color: #555; border: none; border-radius: 50rem; padding: 0.5rem 1.5rem; font-weight: 700; text-transform: uppercase; font-size: 0.9rem; }
.btn-tab:hover { color: var(--color-brand); }
.btn-tab.active { background-color: var(--color-brand-dark); color: white; }
.add-product-trigger { transition: all 0.3s; cursor: pointer; }
.add-product-trigger:hover { transform: translateY(-5px); box-shadow: 6px 6px 0px rgba(0,0,0,1); background-color: #fffdf0; }
.fade-in { animation: fadeIn 0.4s ease-in-out; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
</style>

@push('scripts')
<script>
    function switchTab(tabName) {
        document.querySelectorAll('.tab-section').forEach(el => el.classList.add('d-none'));
        document.querySelectorAll('.btn-tab').forEach(el => el.classList.remove('active'));
        
        const targetTab = document.getElementById('tab-' + tabName);
        if(targetTab) {
            targetTab.classList.remove('d-none');
        }
        
        // Đánh dấu button active (chỉ cho button, không phải link)
        event.currentTarget.classList.add('active');
    }
</script>
@endpush

@endsection