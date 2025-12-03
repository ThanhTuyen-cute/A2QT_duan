@extends('app')

@section('content')

<style>
@import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&display=swap');

body { font-family: 'Lora', serif; }

.admin-products-wrapper {
    background: #f4f5f7;
    min-height: 100vh;
    padding: 2rem 0;
}

.header-section {
    background: white;
    border-bottom: 2px solid #000;
    padding: 2rem 0;
    margin-bottom: 2rem;
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.filter-tabs {
    display: flex;
    gap: 1rem;
    border-bottom: 2px solid #000;
    padding: 0 0 1rem 0;
    margin-bottom: 2rem;
}

.filter-tab {
    padding: 0.75rem 2rem;
    background: white;
    border: 2px solid #000;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    color: #000;
}

.filter-tab:hover { background: #000; color: white; }
.filter-tab.active { background: #000; color: white; }

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}

.product-card-admin {
    background: white;
    border: 2px solid #000;
    position: relative;
    overflow: hidden;
    transition: all 0.3s;
}

.product-card-admin:hover {
    transform: translateY(-5px);
    box-shadow: 5px 5px 0 rgba(0,0,0,1);
}

.product-image {
    width: 100%;
    height: 300px;
    object-fit: cover;
    border-bottom: 2px solid #000;
}

.product-info { padding: 1rem; }

.product-name {
    font-weight: 700;
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.product-price {
    font-weight: 600;
    color: #dc3545;
    margin-bottom: 0.5rem;
}

.product-stock { font-size: 0.9rem; color: #6c757d; }

.product-actions {
    display: flex;
    gap: 0.5rem;
    margin-top: 1rem;
}

.btn-toggle-visibility, .btn-delete {
    flex: 1;
    padding: 0.5rem;
    border: 2px solid #000;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    font-size: 0.85rem;
}

.btn-toggle-visibility {
    background: white;
    color: #000;
}

.btn-toggle-visibility:hover {
    background: #000;
    color: white;
}

.btn-delete {
    background: #dc3545;
    color: white;
    border-color: #dc3545;
}

.btn-delete:hover {
    background: #bb2d3b;
}

.product-hidden { opacity: 0.5; }

.btn-back {
    background: #000;
    color: white;
    padding: 0.75rem 1.5rem;
    border: 2px solid #000;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-back:hover {
    background: white;
    color: #000;
}

.alert-success {
    background: #d4edda;
    border: 2px solid #28a745;
    color: #155724;
    padding: 1rem;
    margin-bottom: 1rem;
    font-weight: 600;
}
</style>

<div class="admin-products-wrapper">
    <div class="header-section">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h1 class="page-title mb-0">Quản Lý Sản Phẩm</h1>
                <a href="{{ route('admin.dashboard') }}" class="btn-back">
                    <i class="bi bi-arrow-left me-2"></i>Quay Lại Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="container">
        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        @endif

        {{-- Filter Tabs --}}
        <div class="filter-tabs">
            <a href="{{ route('admin.products.manage', ['filter' => 'visible']) }}" 
               class="filter-tab {{ $filter === 'visible' ? 'active' : '' }}">
                Đang Hiển Thị ({{ \App\Models\Product::where('is_visible', true)->count() }})
            </a>
            <a href="{{ route('admin.products.manage', ['filter' => 'hidden']) }}" 
               class="filter-tab {{ $filter === 'hidden' ? 'active' : '' }}">
                Đã Ẩn ({{ \App\Models\Product::where('is_visible', false)->count() }})
            </a>
            <a href="{{ route('admin.products.manage', ['filter' => 'all']) }}" 
               class="filter-tab {{ $filter === 'all' ? 'active' : '' }}">
                Tất Cả ({{ \App\Models\Product::count() }})
            </a>
        </div>

        {{-- Product Grid --}}
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card-admin {{ !$product->is_visible ? 'product-hidden' : '' }}" 
                         data-id="{{ $product->id }}">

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
                            <div class="product-stock">
                                @if($product->track_inventory)
                                    Kho: {{ array_sum($product->inventory ?? []) }} sản phẩm
                                @else
                                    Không theo dõi kho
                                @endif
                            </div>
                            
                            <div class="product-actions">
                                <button class="btn-toggle-visibility" 
                                        onclick="toggleVisibility({{ $product->id }}, {{ $product->is_visible ? 'true' : 'false' }})"
                                        title="{{ $product->is_visible ? 'Ẩn sản phẩm' : 'Hiện sản phẩm' }}">
                                    <i class="bi bi-{{ $product->is_visible ? 'eye-slash' : 'eye' }}"></i>
                                    {{ $product->is_visible ? 'ẨN' : 'HIỆN' }}
                                </button>
                                
                                <button class="btn-delete" 
                                        onclick="deleteProduct({{ $product->id }})"
                                        title="Xóa sản phẩm">
                                    <i class="bi bi-trash"></i>
                                    XÓA
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                {{ $products->appends(['filter' => $filter])->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-inbox" style="font-size: 5rem; color: #ddd;"></i>
                <p class="mt-3 text-muted">Không có sản phẩm nào</p>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function toggleVisibility(productId, isVisible) {
    const action = isVisible ? 'ẩn' : 'hiện';
    
    if (confirm(`Bạn có chắc muốn ${action} sản phẩm này?`)) {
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
                location.reload();
            } else {
                alert('Có lỗi xảy ra');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Lỗi kết nối');
        });
    }
}

function deleteProduct(productId) {
    if (confirm('⚠️ BẠN CÓ CHẮC MUỐN XÓA SẢN PHẨM NÀY?\n\nHành động này không thể hoàn tác!')) {
        fetch(`/admin/products/${productId}/delete`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.message);
                location.reload();
            } else {
                alert('❌ ' + data.message);
            }
        })
        .catch(err => {
            console.error(err);
            alert('❌ Lỗi kết nối');
        });
    }
}
</script>
@endpush

@endsection