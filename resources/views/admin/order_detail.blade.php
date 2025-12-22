@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
    use Carbon\Carbon;
    
    // Status Logic
    $statusLabels = [
        'pending' => 'Chờ xử lý',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy'
    ];
    $currentLabel = $statusLabels[$order->status] ?? 'Không rõ';
    $statusClass = 'status-badge-' . $order->status; 
    
    $orderDate = Carbon::parse($order->created_at)->timezone('Asia/Ho_Chi_Minh');
@endphp

{{-- Import Font Lora --}}
<style>
    @import url('https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap');
</style>

<div class="detail-wrapper" style="background-color: var(--color-brand-light); min-height: 100vh;">
    
    {{-- Container giới hạn chiều rộng --}}
    <div class="container content-container">
        
        {{-- NAV BACK --}}
        <div class="mb-5">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark border-2 fw-bold rounded-0 px-4">
                <i class="bi bi-arrow-left me-2"></i>QUAY LẠI
            </a>
        </div>

        {{-- Row g-5: Tạo khoảng cách lớn giữa 2 cột --}}
        <div class="row g-5">
            
            {{-- === CỘT TRÁI: THÔNG TIN ĐƠN HÀNG === --}}
            <div class="col-lg-8">
                <div class="card brutal-card rounded-0 shadow-sm h-100 bg-white">
                    {{-- Header --}}
                    <div class="card-header bg-white header-brutal-bottom p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="text-muted small text-uppercase fw-bold d-block mb-1">Mã đơn hàng</span>
                            <h3 class="fw-bold mb-0">#{{ $order->order_number }}</h3>
                            <span class="text-muted small fst-italic mt-1 d-block">
                                Đặt ngày: {{ $orderDate->format('d/m/Y - H:i') }}
                            </span>
                        </div>
                        <span class="badge-brutal {{ $statusClass }}">
                            {{ $currentLabel }}
                        </span>
                    </div>

                    {{-- Body Table --}}
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="bg-light text-uppercase small text-muted header-brutal-bottom">
                                <tr>
                                    <th class="ps-4 py-3 fw-bold">Sản phẩm</th>
                                    <th class="text-center fw-bold">SL</th>
                                    <th class="text-end pe-4 fw-bold">Tổng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderItems as $item)
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="thumb-box">
                                                    @if($item->product)
                                                        <img src="{{ ProductHelper::getImageUrl($item->product) }}" 
                                                             class="thumb-img" alt="img">
                                                    @else
                                                        <div class="thumb-placeholder">
                                                            <small>IMG</small>
                                                        </div>
                                                    @endif
                                                </div>
                                                
                                                <div class="ms-3">
                                                    <h6 class="mb-0 fw-bold">{{ $item->product_name }}</h6>
                                                    <small class="text-muted">
                                                        {{ $item->color ? $item->color : '' }} 
                                                        {{ $item->size ? '/ Size '.$item->size : '' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-center fw-bold">x{{ $item->quantity }}</td>
                                        <td class="text-end pe-4 fw-bold">
                                            {{ number_format($item->total) }}đ
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="bg-light border-top border-dark">
                                <tr>
                                    <td colspan="2" class="text-end py-4 fw-bold text-uppercase">Tổng thanh toán</td>
                                    <td class="text-end pe-4 py-4 fw-bold fs-4 text-dark">
                                        {{ ProductHelper::formatPrice($order->total_amount) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- === CỘT PHẢI: KHÁCH HÀNG & THAO TÁC === --}}
            <div class="col-lg-4 d-flex flex-column gap-5"> {{-- gap-5 để 2 thẻ dọc tách nhau ra --}}
                
                {{-- 1. THÔNG TIN KHÁCH --}}
                <div class="card brutal-card rounded-0 bg-white">
                    <div class="card-body p-4">
                        <h6 class="section-title">Thông tin khách hàng</h6>
                        
                        <div class="mb-4">
                            <span class="info-label">Họ tên người nhận</span>
                            <span class="fw-bold fs-5">{{ $order->customer_name }}</span>
                        </div>
                        
                        <div class="mb-4">
                            <span class="info-label">Liên hệ</span>
                            <div class="d-flex flex-column mt-1">
                                <a href="tel:{{ $order->customer_phone }}" class="fw-bold text-dark text-decoration-none border-bottom border-dark d-inline-block w-auto" style="width: fit-content;">
                                    <i class="bi bi-telephone me-2"></i>{{ $order->customer_phone }}
                                </a>
                            </div>
                        </div>
                        
                        <div>
                            <span class="info-label">Địa chỉ giao hàng</span>
                            <p class="fw-bold mb-0 mt-1" style="line-height: 1.5;">
                                <i class="bi bi-geo-alt me-2"></i>{{ $order->customer_address }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- 2. XỬ LÝ ĐƠN HÀNG (KÈM GHI CHÚ CỐ ĐỊNH) --}}
                <div class="card brutal-card rounded-0 bg-white">
                    <div class="card-body p-4">
                        <h6 class="section-title mb-4">Thao tác xử lý</h6>
                        
                        <div class="d-flex flex-column gap-3">
                            @if($order->status === 'pending')
                                <button class="btn btn-dark rounded-0 fw-bold py-3 confirm-order" data-id="{{ $order->id }}">
                                    XÁC NHẬN ĐƠN HÀNG
                                </button>
                                <button class="btn btn-outline-danger rounded-0 fw-bold py-3 cancel-order" data-id="{{ $order->id }}">
                                    HỦY ĐƠN HÀNG
                                </button>
                                
                                {{-- Ghi chú cố định cho Pending --}}
                                <div class="static-note mt-2">
                                    <i class="bi bi-info-circle-fill me-2"></i>
                                    <span>Lưu ý: Sau khi xác nhận, đơn hàng sẽ chuyển sang trạng thái "Đang xử lý". Vui lòng kiểm tra kỹ kho hàng.</span>
                                </div>

                            @elseif($order->status === 'processing')
                                <button class="btn btn-primary rounded-0 fw-bold py-3 ship-order" data-id="{{ $order->id }}">
                                    <i class="bi bi-truck me-2"></i>TIẾN HÀNH GIAO HÀNG
                                </button>
                                <button class="btn btn-outline-danger rounded-0 fw-bold py-3 cancel-order" data-id="{{ $order->id }}">
                                    HỦY ĐƠN
                                </button>

                                {{-- Ghi chú cố định cho Processing --}}
                                <div class="static-note mt-2">
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                    <span>Lưu ý: Chỉ bấm "Giao hàng" khi shipper đã lấy hàng. Đơn hàng đang giao sẽ không thể hủy trên hệ thống.</span>
                                </div>

                            @elseif($order->status === 'shipping')
                                <button class="btn btn-success rounded-0 fw-bold py-3 complete-order" data-id="{{ $order->id }}">
                                    <i class="bi bi-check-lg me-2"></i>XÁC NHẬN HOÀN THÀNH
                                </button>

                                {{-- Ghi chú cố định cho Shipping --}}
                                <div class="static-note mt-2">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    <span>Lưu ý: Chỉ xác nhận khi khách đã thanh toán và nhận được hàng. Hành động này sẽ cộng doanh thu vào hệ thống.</span>
                                </div>

                            @else
                                <div class="alert alert-secondary rounded-0 mb-0 text-center small border-dark border">
                                    Đơn hàng đã kết thúc. Không thể thao tác thêm.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL HỦY --}}
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content brutal-card rounded-0">
            <div class="modal-header header-brutal-bottom">
                <h5 class="modal-title fw-bold">Xác nhận hủy đơn hàng</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2 fst-italic">Vui lòng nhập lý do hủy đơn hàng này:</p>
                <textarea class="form-control rounded-0 border-dark" id="cancelReason" rows="3" placeholder="Ví dụ: Khách bom hàng, hết size..."></textarea>
            </div>
            <div class="modal-footer border-top border-dark">
                <button type="button" class="btn btn-outline-dark rounded-0" data-bs-dismiss="modal">Đóng</button>
                <button type="button" class="btn btn-danger rounded-0 fw-bold" id="confirmCancelBtn">Xác nhận Hủy</button>
            </div>
        </div>
    </div>
</div>

<style>
/* --- ÁP DỤNG FONT LORA --- */
body, .detail-wrapper {
    font-family: 'Lora', serif; /* Font Lora cho toàn trang */
}

/* Base Styles */
.detail-wrapper {
    padding-top: 3rem;
    padding-bottom: 5rem;
}
.content-container {
    max-width: 1140px; /* Độ rộng vừa phải */
}

/* Brutal Card & Border */
.brutal-card {
    border: 2px solid #000;
}
.header-brutal-bottom {
    border-bottom: 2px solid #000;
}

/* Typography Custom */
.fw-bold {
    font-weight: 700 !important; /* Đậm hẳn lên */
}
.section-title {
    text-transform: uppercase;
    font-weight: 700;
    border-bottom: 2px solid #000;
    padding-bottom: 0.75rem;
    margin-bottom: 1.5rem;
    letter-spacing: 0.5px;
}
.info-label {
    display: block;
    color: #666;
    font-size: 0.9rem;
    text-transform: uppercase;
    font-weight: 600; /* Nhấn đậm tiêu đề con */
    margin-bottom: 4px;
}

/* Badge Style */
.badge-brutal {
    padding: 0.5rem 1rem;
    border: 1px solid #000;
    font-weight: 700;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 1px;
}
/* Màu trạng thái */
.status-badge-pending { background-color: #ffc107; color: black; }
.status-badge-processing { background-color: #0dcaf0; color: black; }
.status-badge-shipping { background-color: #0d6efd; color: white; }
.status-badge-completed { background-color: #198754; color: white; }
.status-badge-cancelled { background-color: #6c757d; color: white; }

/* Product Image */
.thumb-box {
    width: 64px;
    height: 64px;
    flex-shrink: 0;
    border: 1px solid #000; 
    background-color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
}
.thumb-img { width: 100%; height: 100%; object-fit: cover; }
.thumb-placeholder { width: 100%; height: 100%; background: #eee; display: flex; align-items: center; justify-content: center; font-weight: bold;}

/* --- STATIC NOTE (PHẦN THÔNG BÁO CỐ ĐỊNH) --- */
.static-note {
    background-color: #f8f9fa; /* Nền xám nhẹ */
    border: 1px dashed #000;   /* Viền nét đứt */
    padding: 12px;
    font-size: 0.9rem;
    color: #333;
    display: flex;
    align-items: start;
    line-height: 1.4;
}
.static-note i {
    font-size: 1.1rem;
    margin-top: -2px; 
}
</style>

@push('scripts')
{{-- Script JS Giữ Nguyên --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentOrderId = null;
    const cancelModal = new bootstrap.Modal(document.getElementById('cancelModal'));
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

    document.body.addEventListener('click', function(e) {
        // NÚT XÁC NHẬN
        if(e.target.closest('.confirm-order')) {
            if(confirm('Xác nhận duyệt đơn?')) handleOrderAction(e.target.closest('.confirm-order').dataset.id, 'confirm', e.target);
        // NÚT CHUYỂN GIAO HÀNG
        } else if(e.target.closest('.ship-order')) {
            if(confirm('Chuyển trạng thái giao hàng?')) handleOrderAction(e.target.closest('.ship-order').dataset.id, 'shipping', e.target);
        // NÚT HOÀN THÀNH    
        } else if(e.target.closest('.complete-order')) {
            if(confirm('Hoàn thành đơn hàng?')) handleOrderAction(e.target.closest('.complete-order').dataset.id, 'complete', e.target);
        // NÚT HỦY ĐƠN HÀNG
        } else if(e.target.closest('.cancel-order')) {
            currentOrderId = e.target.closest('.cancel-order').dataset.id;
            document.getElementById('cancelReason').value = '';
            cancelModal.show();
        }
    });

    document.getElementById('confirmCancelBtn').addEventListener('click', function() {
        const reason = document.getElementById('cancelReason').value.trim();
        if(reason.length < 5) return alert('Nhập lý do > 5 ký tự');
        
        const btn = this; btn.disabled = true; btn.innerText = '...';
        
        fetch(`/admin/orders/${currentOrderId}/cancel`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken},
            body: JSON.stringify({ reason: reason })
        }).then(res => res.json()).then(d => {
            if(d.success) location.reload(); else alert(d.message);
        }).finally(() => { btn.disabled = false; btn.innerText = 'Xác nhận hủy'; cancelModal.hide(); });
    });

    function handleOrderAction(id, action, btn) {
        const txt = btn.innerText; btn.disabled = true; btn.innerText = '...';
        fetch(`/admin/orders/${id}/${action}`, {
            method: 'POST',
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken}
        }).then(res => res.json()).then(d => {
            if(d.success) location.reload(); else { alert(d.message); btn.disabled=false; btn.innerText=txt; }
        });
    }
});
</script>
@endpush

@endsection