@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
    use App\Models\Product; // Cần dùng để đếm số lượng sản phẩm bị ẩn
@endphp


<div class="admin-products-wrapper">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 style="font-size: 2rem; font-weight: 700; text-transform: uppercase;">Quản Lý Sản Phẩm</h1>
            <a href="{{ route('admin.dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left me-2"></i>Quay Lại Dashboard
            </a>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        {{-- PHẦN TABS LỌC --}}
        <div class="filter-tabs">
            <a href="{{ route('admin.products.manage', ['filter' => 'visible']) }}" 
               class="{{ $filter == 'visible' ? 'active' : '' }}">
                Sản Phẩm Đang Hiển Thị
            </a>
            <a href="{{ route('admin.products.manage', ['filter' => 'hidden']) }}" 
               class="{{ $filter == 'hidden' ? 'active' : '' }}">
                Sản Phẩm Đã Bị Ẩn ({{ $filter == 'hidden' ? $products->total() : Product::where('is_visible', false)->count() }})
            </a>
        </div>
        {{-- KẾT THÚC PHẦN TABS LỌC --}}

        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card-admin {{ !$product->is_visible ? 'product-hidden' : '' }}" 
                         id="product-{{ $product->id }}"
                         data-id="{{ $product->id }}"
                         {{-- ĐÃ SỬA: Dùng data-detail-url và trỏ đến Public Detail Route --}}
                         data-detail-url="{{ route('product.detail', $product->id . '-' . $product->slug) }}"
                         {{-- ĐÃ SỬA: Đổi tên hàm --}}
                         onclick="navigateToProductDetail(event, this)"> 

                        <img src="{{ \App\Helpers\ProductHelper::getImageUrl($product) }}" 
                             class="product-image" 
                             alt="{{ $product->name }}">
                        
                        <div class="product-info">
                            <h3 class="product-name">{{ $product->name }}</h3>
                            <div class="product-price">
                                {{ number_format($product->price) }}đ
                                @if($product->sale_price)
                                    <del class="text-muted ms-2">{{ number_format($product->sale_price) }}đ</del>
                                @endif
                            </div>
                            <div class="product-stock" id="stock-display-{{ $product->id }}">
                                @if($product->track_inventory)
                                    <strong>Kho:</strong> <span class="stock-value">{{ $product->total_stock }}</span> sản phẩm
                                @else
                                    Không theo dõi kho
                                @endif
                            </div>
                            
                            {{-- Thêm onclick="event.stopPropagation();" để ngăn việc click vào nút hành động cũng chuyển hướng --}}
                            <div class="product-actions" onclick="event.stopPropagation();">
                                <a href="{{ route('admin.products.edit', $product->id) }}" 
                                   class="btn-action" title="Chỉnh sửa">
                                    <i class="bi bi-pencil"></i> SỬA
                                </a>
                                
                                @if($product->track_inventory)
                                <button class="btn-action" 
                                        onclick="toggleStockEditor({{ $product->id }})"
                                        title="Cập nhật kho">
                                    <i class="bi bi-box-seam"></i> KHO
                                </button>
                                @endif
                                
                                {{-- Nút Ẩn/Hiện --}}
                                <button class="btn-action" 
                                        onclick="toggleVisibility({{ $product->id }}, {{ $product->is_visible ? 'true' : 'false' }})"
                                        title="{{ $product->is_visible ? 'Ẩn' : 'Hiện' }}">
                                    <i class="bi bi-{{ $product->is_visible ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </div>
                        </div>

                        {{-- PHẦN CẬP NHẬT KHO --}}
                        @if($product->track_inventory)
                        {{-- Thêm onclick="event.stopPropagation();" để ngăn việc click vào editor cũng chuyển hướng --}}
                        <div class="stock-editor" id="stock-editor-{{ $product->id }}" onclick="event.stopPropagation();">
                            <div class="qty-control">
                                <button class="qty-btn" onclick="changeQty({{ $product->id }}, -10)">-10</button>
                                <button class="qty-btn" onclick="changeQty({{ $product->id }}, -1)">-</button>
                                <input type="number" 
                                       class="qty-input" 
                                       id="qty-input-{{ $product->id }}" 
                                       value="{{ $product->total_stock }}"
                                       min="0">
                                <button class="qty-btn" onclick="changeQty({{ $product->id }}, 1)">+</button>
                                <button class="qty-btn" onclick="changeQty({{ $product->id }}, 10)">+10</button>
                            </div>
                            <button class="btn-update-stock" onclick="updateStock({{ $product->id }})">
                                <i class="bi bi-check-lg me-2"></i>CẬP NHẬT KHO
                            </button>
                        </div>
                        @endif
                    </div>
                @endforeach
            </div>

            @if($products->hasPages())
                <div class="mt-4">
                    {{ $products->appends(['filter' => $filter])->links() }}
                </div>
@endif
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 5rem; color: #ddd;"></i>
                <p class="mt-3 text-muted">
                    @if ($filter == 'hidden')
                        Tuyệt vời! Hiện không có sản phẩm nào bị ẩn.
                    @else
                        Không có sản phẩm nào đang hiển thị.
                    @endif
                </p>
            </div>
        @endif
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-products.css') }}">
@endpush

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;


//  HÀM CHUYỂN HƯỚNG 
function navigateToProductDetail(event, cardElement) {
    // Lấy URL từ thuộc tính data-detail-url
    const url = cardElement.getAttribute('data-detail-url'); 
    if (url) {
        window.location.href = url; 
    }
}

// BẬT/TẮT PHẦN CHỈNH SỬA KHO
function toggleStockEditor(productId) {
    const editor = document.getElementById(`stock-editor-${productId}`);
    const isActive = editor.classList.contains('active');
    
    // Đóng tất cả editor khác
    document.querySelectorAll('.stock-editor').forEach(el => el.classList.remove('active'));
    
    // Bật/tắt editor hiện tại
    if (!isActive) {
        editor.classList.add('active');
    }
}

// THAY ĐỔI SỐ LƯỢNG
function changeQty(productId, delta) {
    const input = document.getElementById(`qty-input-${productId}`);
    let currentValue = parseInt(input.value) || 0;
    let newValue = currentValue + delta;
    
    if (newValue < 0) newValue = 0;
    
    input.value = newValue;
}

// CẬP NHẬT KHO
function updateStock(productId) {
    const input = document.getElementById(`qty-input-${productId}`);
    // 1. Lấy số lượng từ ô input
    const newStock = parseInt(input.value);
    
    if (isNaN(newStock) || newStock < 0) {
        alert('⚠️ Vui lòng nhập số lượng hợp lệ!');
        return;
    }
    
    if (!confirm(`Xác nhận cập nhật kho thành ${newStock} sản phẩm?`)) {
        return;
    }
    
    // 2. Gửi thư ngầm (fetch) về Server
    fetch(`/admin/products/${productId}/update-stock`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify({ new_total_stock: newStock })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) { 
            alert('' + data.message);
            
            // Cập nhật hiển thị số lượng
            const stockDisplay = document.querySelector(`#stock-display-${productId} .stock-value`);
            if (stockDisplay) {
                stockDisplay.textContent = data.new_total_stock;
            }
            
            // Đóng editor
            document.getElementById(`stock-editor-${productId}`).classList.remove('active');
            
            // Tải lại trang để cập nhật danh sách (vì trạng thái is_visible có thể thay đổi)
            if (data.new_total_stock === 0 || '{{ $filter }}' != (data.new_total_stock > 0 ? 'visible' : 'hidden')) {
                 setTimeout(() => location.reload(), 500);
            }
        } else {
            alert('❌ ' + data.message);
        }
        //--> 3. Nếu Server bảo OK:
             // - Cập nhật số hiển thị trên màn hình ngay lập tức (không cần load lại trang)
             // - Đóng bảng chỉnh kho lại
    })
    .catch(err => {
        console.error(err);
        alert('❌ Lỗi kết nối server');
    });
}

// ẨN/HIỆN SẢN PHẨM (giữ nguyên)
function toggleVisibility(productId, isVisible) {
    const action = isVisible ? 'ẩn' : 'hiện';
    
    // Hỏi xác nhận: "Bạn có chắc muốn ẩn không?"
    if (confirm(`Bạn có chắc muốn ${action} sản phẩm này?`)) {

        // Gửi thư ngầm về Server báo đổi trạng thái
        fetch(`/admin/products/${productId}/toggle-visibility`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // Tự động load lại trang để chuyển sản phẩm sang tab tương ứng
                location.reload(); 
            } else {
                alert('Có lỗi xảy ra');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Lỗi kết nối');
        });
        // Sau khi xong, Load lại trang (F5)
            // Tại sao phải Load lại? 
            // Vì nếu bạn ẩn sản phẩm, nó sẽ biến mất khỏi tab "Đang Hiện" và bay sang tab "Đã Ẩn".
            // Việc load lại trang giúp cập nhật danh sách đúng nhất.
    }
}

</script>
@endpush

@endsection