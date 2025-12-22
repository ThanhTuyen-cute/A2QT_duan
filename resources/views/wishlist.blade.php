@extends('app')

@section('content')
<div class="container my-5">
    <div class="wishlist-header mb-4">
        <h1 class="page-title">
            <i class="bi bi-heart-fill me-2"></i>
            Danh Sách Yêu Thích
        </h1>
        <p class="text-muted">{{ count($wishlists) }} sản phẩm</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(count($wishlists) > 0)
        <div class="wishlist-grid">
            @foreach($wishlists as $item)
                @php
                    $product = $item->product;
                @endphp
                <x-product-card :product="$product" />
            @endforeach
        </div>
    @else
        <div class="empty-wishlist">
            <i class="bi bi-heart"></i>
            <h3>Danh sách yêu thích trống</h3>
            <p>Hãy thêm sản phẩm yêu thích để không bỏ lỡ chúng!</p>
            <a href="{{ url('/') }}" class="btn-shop-now">
                <i class="bi bi-arrow-left me-2"></i>Tiếp tục mua sắm
            </a>
        </div>
    @endif
</div>

<style>
.wishlist-header {
    text-align: center;
    padding: 40px 0 20px;
    border-bottom: 2px solid var(--color-brand-dark, #000);
}

.page-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--color-brand-dark, #000);
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.wishlist-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
    margin-top: 40px;
}

.empty-wishlist {
    text-align: center;
    padding: 100px 20px;
    background: #fafafa;
    border-radius: 0;
    margin-top: 40px;
}

.empty-wishlist i {
    font-size: 100px;
    color: #ddd;
    margin-bottom: 24px;
}

.empty-wishlist h3 {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--color-brand-dark, #000);
    margin-bottom: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.empty-wishlist p {
    color: #666;
    margin-bottom: 32px;
    font-size: 1rem;
}

.btn-shop-now {
    display: inline-block;
    padding: 14px 36px;
    background: var(--color-brand-dark, #000);
    color: white;
    text-decoration: none;
    font-weight: 700;
    border-radius: 0;
    transition: all 0.3s ease;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-size: 0.95rem;
}

.btn-shop-now:hover {
    background: #333;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

/* Responsive */
@media (max-width: 1200px) {
    .wishlist-grid {
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }
}

@media (max-width: 992px) {
    .wishlist-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 18px;
    }
}

@media (max-width: 576px) {
    .page-title {
        font-size: 1.5rem;
    }
    
    .wishlist-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .empty-wishlist {
        padding: 60px 20px;
    }
    
    .empty-wishlist i {
        font-size: 70px;
    }
}
</style>
@endsection