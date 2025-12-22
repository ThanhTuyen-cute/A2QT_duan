@extends('app')
@php
    use App\Helpers\ProductHelper;
@endphp

@section('content')

{{-- 1. HERO BANNER - Tối giản, tập trung --}}
<section class="aqt-hero-banner">
    <div class="aqt-hero-background-wrapper">
        <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_home_5.jpeg" 
             alt="Thời trang nam nữ"
             onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'"> 
    </div>

    <div class="aqt-hero-content">
        <p class="aqt-tagline">MADE IN VIETNAM. DEDICATED TO VIETNAM</p> 
        <h1>KHÁM PHÁ NGHỆ THUẬT THỜI TRANG</h1>
        <p class="aqt-hero-subtitle">Nơi phong cách gặp gỡ chất lượng</p>
    </div>
</section>

{{-- 2. MANIFESTO SECTION - Tuyên ngôn thương hiệu --}}
<section class="aqt-manifesto">
    <div class="aqt-manifesto-container">
        <div class="aqt-manifesto-content">
            <h2>Thời Trang Không Chỉ Là Vẻ Ngoài</h2>
            <p>Đó là cách bạn cảm nhận, cách bạn di chuyển, cách bạn sống. Mỗi món đồ chúng tôi tạo ra đều mang một sứ mệnh: giúp bạn tự tin thể hiện bản thân một cách chân thực nhất.</p>
        </div>
    </div>
</section>


{{-- 3. BRAND STORY - Layout 2 cột cân đối --}}
<section class="aqt-brand-story">
    <div class="aqt-story-grid">
        <div class="aqt-story-image">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_about_1.jpeg" 
                 alt="Câu chuyện thương hiệu"
                 onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
        </div>
        <div class="aqt-story-content">
            <span class="aqt-story-label">VỀ CHÚNG TÔI</span>
            <h2>Thời Trang Là<br>Nghệ Thuật Sống</h2>
            <p>Chúng tôi tin rằng mỗi trang phục không chỉ đơn thuần là vải vóc, mà là cách bạn thể hiện chính mình, là câu chuyện bạn muốn kể.</p>
            <p>Từ chất liệu cao cấp đến từng đường may tỉ mỉ, chúng tôi tạo nên những món đồ vượt thời gian - đơn giản nhưng tinh tế, hiện đại nhưng bền vững.</p>
            <a href="#" class="aqt-btn-outline">TÌM HIỂU THÊM</a>
        </div>
    </div>
</section>

{{-- 4. VALUES - Grid 3 cột tối giản --}}
<section class="aqt-values">
    <div class="aqt-values-container">
        <div class="aqt-value-item">
            <div class="aqt-value-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 2L2 7l10 5 10-5-10-5z"/>
                    <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                </svg>
            </div>
            <h3>Chất Lượng</h3>
            <p>Chất liệu cao cấp, bền đẹp theo thời gian</p>
        </div>
        
        <div class="aqt-value-item">
            <div class="aqt-value-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 6v6l4 2"/>
                </svg>
            </div>
            <h3>Vượt Thời Gian</h3>
            <p>Thiết kế tối giản, dễ phối đồ mọi dịp</p>
        </div>
        
        <div class="aqt-value-item">
            <div class="aqt-value-icon">
                <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                </svg>
            </div>
            <h3>Bền Vững</h3>
            <p>Sản xuất có trách nhiệm với môi trường</p>
        </div>
    </div>
</section>

{{-- 5. SPLIT CONTENT - Asymmetric layout --}}
<section class="aqt-split-section">
    <div class="aqt-split-content">
        <div class="aqt-split-text">
            <h2>Phong Cách<br>Của Riêng Bạn</h2>
            <p>Mỗi người đều có một câu chuyện riêng, một cá tính độc đáo. Thời trang của chúng tôi không định hình bạn - nó giúp bạn tự do thể hiện con người thật của mình.</p>
        </div>
        <div class="aqt-split-image">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}home_nam.jpg" 
                 alt="Phong cách cá nhân"
                 onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
        </div>
    </div>
</section>

{{-- 6. QUOTE - Minimal & Bold --}}
<section class="aqt-quote">
    <div class="aqt-quote-container">
        <blockquote>
            <p>"Thời trang là cách tức thì nhất để thể hiện bản thân"</p>
            <cite>— MIUCCIA PRADA</cite>
        </blockquote>
    </div>
</section>

{{-- 7. FINAL CTA - Image banner với text overlay --}}
<section class="aqt-cta-banner">
    <div class="aqt-cta-background">
        <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}4.jpg" 
             alt="Khám phá bộ sưu tập"
             onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
    </div>
    <div class="aqt-cta-content">
        <h2>Hãy Là Chính Mình</h2>
        <p>Không theo đuổi ai, không bắt chước điều gì</p>
        <a href="#" class="aqt-btn-primary">KHÁM PHÁ BỘ SƯU TẬP</a>
    </div>
</section>

{{-- 8. NEWSLETTER - Compact & Clean --}}
<section class="aqt-newsletter">
    <div class="aqt-newsletter-container">
        <h2>Nhận Ưu Đãi Độc Quyền</h2>
        <p>Đăng ký để nhận thông tin về sản phẩm mới và khuyến mãi đặc biệt</p>
        <form class="aqt-newsletter-form" onsubmit="event.preventDefault(); alert('Cảm ơn bạn đã đăng ký!');">
            <input type="email" placeholder="Email của bạn" required>
            <button type="submit">ĐĂNG KÝ</button>
        </form>
    </div>
</section>

@endsection

