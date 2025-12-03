@extends('app')

{{-- ========================================================= --}}
{{-- 🚀 LẤY SẢN PHẨM CHO BANNER --}}
{{-- ========================================================= --}}
@inject('productRepository', 'App\Repositories\ProductRepository')
@php
    use App\Helpers\ProductHelper;
    $miniProducts = $productRepository->getRandomProducts(2);
@endphp

@section('content')

{{-- 1. HERO BANNER --}}
<section class="aqt-hero-banner">
    <div class="aqt-hero-background-wrapper">
        <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_home_5.jpeg" 
             alt="Thời trang nam nữ"
             onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'"> 
    </div>

    <div class="aqt-hero-content">
        <p class="aqt-tagline">MADE IN VIETNAM. DEDICATED TO VIETNAM</p> 
        <h1 style="line-height: 1.3;">KHÁM PHÁ NGHỆ THUẬT <br> THỜI TRANG</h1>
    </div>
    
    <div class="aqt-banner-products">
        @foreach($miniProducts->take(2) as $index => $product)
            <div class="aqt-product-mini {{ $index == 1 ? 'aqt-reversed-layout' : '' }}">
                <div class="text-content">
                    <p class="product-name" style="font-size: 16.5px">{{ $product->name }}</p>
                    <p class="product-price" style="font-size: 15px">{!! ProductHelper::getPriceHtml($product) !!}</p>
                    <a href="{{ route('product.detail', ['slug' => $product->id . '-' . $product->slug]) }}" class="aqt-shop-now">MUA NGAY</a>
                </div>
                <img src="{{ ProductHelper::getImageUrl($product) }}" 
                     alt="{{ $product->name }}"
                     onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
            </div>
        @endforeach
    </div>
</section>

{{-- 2. THỜI TRANG LÀ NGHỆ THUẬT SỐNG --}}
<section class="aqt-content-section">
    <div class="aqt-content-container">
        <div class="aqt-content-text">
            <h2>Thời Trang Là <br> Nghệ Thuật Sống</h2>
            <p>Chúng tôi tin rằng mỗi trang phục không chỉ đơn thuần là vải vóc, mà là cách bạn thể hiện chính mình, là câu chuyện bạn muốn kể.</p>
            <p>Từ chất liệu cao cấp đến từng đường may tỉ mỉ, chúng tôi tạo nên những món đồ vượt thời gian - đơn giản nhưng tinh tế, hiện đại nhưng bền vững.</p>
        </div>
        <div class="aqt-content-image">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_about_1.jpeg" 
                 alt="Nghệ thuật sống"
                 onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
        </div>
    </div>
</section>

{{-- 3. PHONG CÁCH CỦA RIÊNG BẠN --}}
<section class="aqt-content-section">
    <div class="aqt-content-container">
        <div class="aqt-content-text">
            <h2>Phong Cách <br> Của Riêng Bạn</h2>
            <p>Mỗi người đều có một câu chuyện riêng, một cá tính độc đáo. Thời trang của chúng tôi không định hình bạn - nó giúp bạn tự do thể hiện con người thật của mình.</p>
            <p>Từ những thiết kế tối giản dành cho người yêu sự thanh lịch, đến những món đồ mạnh mẽ cho những tâm hồn bụi bặm - chúng tôi có tất cả.</p>
        </div>
        <div class="aqt-content-image">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}home_nam.jpg" 
                 alt="Phong cách riêng"
                 onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
        </div>
    </div>
</section>

{{-- 4. QUOTE SECTION --}}
<section class="aqt-quote-section">
    <div class="aqt-quote-text">
        <h2>"Thời trang là cách tức thì nhất để thể hiện bản thân"</h2>
        <p class="aqt-quote-author">— MIUCCIA PRADA</p>
    </div>
</section>

{{-- 5. CHẤT LƯỢNG & BỀN VỮNG --}}
<section class="aqt-content-section">
    <div class="aqt-content-container">
        <div class="aqt-content-text">
            <h2>Chất Lượng <br> & Bền Vững</h2>
            <p>Chúng tôi không theo đuổi xu hướng nhất thời. Thay vào đó, chúng tôi tạo ra những món đồ bạn sẽ yêu thích và mặc hàng năm trời.</p>
            <p>Sản xuất có trách nhiệm, sử dụng chất liệu thân thiện môi trường, hỗ trợ nghệ nhân địa phương - đó là cam kết của chúng tôi với tương lai.</p>
        </div>
        <div class="aqt-content-image">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}4.jpg" 
                 alt="Chất lượng bền vững"
                 onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
        </div>
    </div>
</section>

{{-- 6. GIÁ TRỊ CỐT LÕI --}}
<section class="aqt-values">
    <h2 class="aqt-values-title">GIÁ TRỊ CỐT LÕI</h2>
    <div class="aqt-values-grid">
        <div class="aqt-value-item">
            <div class="aqt-value-icon">✦</div>
            <h3>Chất Lượng</h3>
            <p>Chỉ sử dụng chất liệu cao cấp, bền đẹp theo thời gian. Mỗi sản phẩm được kiểm tra kỹ lưỡng trước khi đến tay bạn.</p>
        </div>
        <div class="aqt-value-item">
            <div class="aqt-value-icon">✦</div>
            <h3>Thiết Kế</h3>
            <p>Phong cách tối giản nhưng tinh tế, dễ phối đồ và phù hợp với mọi dịp. Thời trang vượt thời gian.</p>
        </div>
        <div class="aqt-value-item">
            <div class="aqt-value-icon">✦</div>
            <h3>Bền Vững</h3>
            <p>Sản xuất có trách nhiệm với môi trường. Chúng tôi tin vào thời trang chậm - ít hơn nhưng tốt hơn.</p>
        </div>
    </div>
</section>

{{-- 7. IMAGE BANNER --}}
<section class="aqt-image-banner">
    <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_home_5.jpeg" 
         alt="Banner"
         onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
    <div class="aqt-banner-text">
        <h2>Hãy Là Chính Mình</h2>
        <p>Không theo đuổi ai, không bắt chước điều gì - chỉ đơn giản là bạn</p>
    </div>
</section>

{{-- 8. NEWSLETTER --}}
<section class="aqt-newsletter">
    <div class="aqt-newsletter-container">
        <h2>ĐĂNG KÝ NHẬN ƯU ĐÃI</h2>
        <p>Nhận thông tin về sản phẩm mới và ưu đãi độc quyền</p>
        <form class="aqt-newsletter-form" onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã đăng ký!');">
            <input type="email" class="aqt-newsletter-input" placeholder="Email của bạn" required>
            <button type="submit" class="aqt-newsletter-button">ĐĂNG KÝ</button>
        </form>
    </div>
</section>

@endsection