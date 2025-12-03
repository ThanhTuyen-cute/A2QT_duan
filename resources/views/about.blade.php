@extends('app')

@section('title', 'CÂU CHUYỆN A2QT | VỀ CHÚNG TÔI')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<style>
    /* --- 1. FIX LỖI 2 THANH CUỘN (Giữ nguyên) --- */
    html, body {
        overflow-x: hidden;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    
    .about-page {
        width: 100%;
        display: block;
    }

    /* --- 2. FIX LỖI CHỒNG CHÉO NỘI DUNG (MỚI) --- */
    
    /* Tạo một khung bao bọc banner có chiều cao cứng */
    .hero-wrapper {
        position: relative;
        width: 100%;
        height: 90vh; /* Chiều cao cố định = 60% màn hình */
        overflow: hidden;
        background-color: #000; /* Màu nền dự phòng */
        display: block; /* Đảm bảo khối luôn hiển thị */
    }

    /* Ảnh banner bắt buộc phải nằm gọn trong khung này */
    .hero-bg-custom {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        opacity: 0.8; /* Làm tối ảnh xíu để chữ trắng nổi hơn */
    }

    /* Nội dung chữ trên banner */
    .hero-content-custom {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: white;
        z-index: 2;
        width: 100%;
        text-shadow: 0 2px 10px rgba(0,0,0,0.5);
    }

    /* --- 3. CSS GIAO DIỆN NỘI DUNG --- */

    .section-spacer {
        padding: 5rem 0; /* Khoảng cách thoáng giữa các phần */
        position: relative;
        background: #fff; /* Đặt nền trắng để chắc chắn không bị trong suốt đè lên nhau */
        z-index: 10;
    }

    /* Typography */
    .about-heading {
        font-size: 2.2rem;
        font-weight: 800;
        letter-spacing: 1px;
        text-transform: uppercase;
        margin-bottom: 1.5rem;
        position: relative;
        display: inline-block;
        color: #000;
    }
    
    .about-heading::after {
        content: '';
        display: block;
        width: 50px;
        height: 3px;
        background-color: #000;
        margin-top: 15px;
    }

    .text-content {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #555;
        text-align: justify;
    }

    /* Card Giá Trị Cốt Lõi */
    .value-card {
        padding: 3rem 2rem;
        border: 1px solid #eee;
        transition: all 0.4s ease;
        height: 100%;
        background: #fff;
        border-radius: 0; 
    }

    .value-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.08);
        border-color: #000;
    }

    .value-icon {
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
        color: #000;
    }

    /* Banner Quote */
    .quote-banner {
        background-color: #111;
        color: #fff;
        padding: 5rem 1rem;
        text-align: center;
        margin: 0; /* Reset margin */
        width: 100%;
        position: relative;
    }

    .quote-text {
        font-size: 1.5rem;
        font-style: italic;
        font-weight: 300;
        max-width: 900px;
        margin: 0 auto;
        line-height: 1.6;
    }

    /* Ảnh style */
    .img-fluid-custom {
        width: 100%;
        height: 100%;
        object-fit: cover;
        min-height: 400px;
        filter: contrast(1.05);
    }
</style>
@endpush

@section('content')
<main class="about-page">
    
    {{-- 1. HERO SECTION (Đã fix khung cứng height: 60vh) --}}
    <section class="hero-wrapper" data-aos="fade-down" data-aos-duration="1500">
        {{-- Ảnh nền --}}
        <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_about_1.jpeg" 
             alt="A2QT Banner" 
             class="hero-bg-custom"
             onerror="this.src='https://images.unsplash.com/photo-1469334031218-e382a71b716b?q=80&w=2070&auto=format&fit=crop'">
        
        {{-- Nội dung chữ --}}
        <div class="hero-content-custom">
            <h1 class="display-3 fw-bold text-uppercase">VỀ CHÚNG TÔI</h1>
            <h2 class="h4 fw-light mt-2">Khẳng định bản sắc - Đánh thức phong cách</h2>
        </div>
    </section>

    <div class="container">
        {{-- 2. CÂU CHUYỆN (Sẽ tự động nằm dưới banner nhờ layout block) --}}
        <section class="section-spacer">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                    <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}12.jpg" 
                         alt="A2QT Story" 
                         class="img-fluid-custom">
                </div>
                <div class="col-lg-6 ps-lg-5" data-aos="fade-left" data-aos-duration="1000">
                    <h2 class="about-heading">Khởi Nguồn Đam Mê</h2>
                    <div class="text-content">
                        <p>
                            Thành lập vào năm 2020, <strong>A2QT</strong> không chỉ đơn thuần là một thương hiệu thời trang. Chúng tôi ra đời từ khát khao tìm kiếm sự cân bằng hoàn hảo giữa tính <em>ứng dụng (minimalism)</em> và cái tôi <em>khác biệt (streetwear)</em>.
                        </p>
                        <p>
                            Chúng tôi tin rằng trang phục bạn mặc là lời giới thiệu không lời về con người bạn. Tại A2QT, từng thớ vải, từng đường kim đều được chăm chút để bạn luôn cảm thấy tự tin nhất khi bước ra đường.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. GIÁ TRỊ CỐT LÕI --}}
        <section class="section-spacer pt-0"> {{-- pt-0 để kéo gần phần trên chút --}}
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="h2 fw-bold text-uppercase">Giá Trị Cốt Lõi</h2>
                <p class="text-muted">Điều gì làm nên sự khác biệt của A2QT?</p>
            </div>

            <div class="row g-4">
                {{-- Value 1 --}}
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="value-card text-center">
                        <div class="value-icon"><i class="bi bi-gem"></i></div>
                        <h5 class="fw-bold text-uppercase mb-3">Chất Lượng Tiên Quyết</h5>
                        <p class="text-muted mb-0">
                            Không chạy theo số lượng đại trà. Chúng tôi tập trung vào độ bền màu, form dáng chuẩn và cảm giác thoải mái tuyệt đối.
                        </p>
                    </div>
                </div>

                {{-- Value 2 --}}
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="value-card text-center">
                        <div class="value-icon"><i class="bi bi-palette"></i></div>
                        <h5 class="fw-bold text-uppercase mb-3">Thiết Kế Độc Bản</h5>
                        <p class="text-muted mb-0">
                            Sự kết hợp giữa xu hướng hiện đại và dấu ấn riêng biệt. Nổi bật theo cách tinh tế nhất.
                        </p>
                    </div>
                </div>

                {{-- Value 3 --}}
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="value-card text-center">
                        <div class="value-icon"><i class="bi bi-person-check"></i></div>
                        <h5 class="fw-bold text-uppercase mb-3">Khách Hàng Là Bạn</h5>
                        <p class="text-muted mb-0">
                            A2QT lắng nghe mọi phản hồi để hoàn thiện. Chúng tôi cùng bạn định hình phong cách.
                        </p>
                    </div>
                </div>
            </div>
        </section>

    </div> {{-- End container --}}

    {{-- 4. QUOTE BANNER --}}
    {{-- Đưa ra ngoài container để full màn hình --}}
    <section class="quote-banner" data-aos="zoom-in">
        <div class="container">
            <p class="quote-text">
                "Fashion is what you buy. Style is what you do with it.<br>
                Đừng để trang phục định nghĩa bạn. Hãy để bạn định nghĩa trang phục."
            </p>
            <div class="mt-4 opacity-50">
                <span style="letter-spacing: 3px; font-size: 0.9rem;">— A2QT STUDIO —</span>
            </div>
        </div>
    </section>

    <div class="container">
        {{-- 5. PHONG CÁCH --}}
        <section class="section-spacer">
            <div class="row align-items-center gy-5 flex-row-reverse">
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}32.jpg" 
                         alt="A2QT Style" 
                         class="img-fluid-custom">
                </div>
                <div class="col-lg-6 pe-lg-5" data-aos="fade-right" data-aos-duration="1000">
                    <h2 class="about-heading">Phong Cách Của Bạn</h2>
                    <div class="text-content">
                        <p class="mb-4">
                            Cuộc sống là sự đa dạng sắc màu. <strong>A2QT</strong> mang đến các dòng sản phẩm linh hoạt để bạn tự do chuyển mình trong mọi hoàn cảnh:
                        </p>
                        <ul class="list-unstyled ms-2">
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check2-square me-3 mt-1 fs-5"></i>
                                <div><strong>Basic Essential:</strong> Đơn giản, tinh tế cho ngày thường nhật năng động.</div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check2-square me-3 mt-1 fs-5"></i>
                                <div><strong>Streetwear Spirit:</strong> Phá cách, bụi bặm và đầy ngẫu hứng.</div>
                            </li>
                            <li class="mb-3 d-flex align-items-start">
                                <i class="bi bi-check2-square me-3 mt-1 fs-5"></i>
                                <div><strong>Signature Line:</strong> Những thiết kế giới hạn (Limited) dành riêng cho dịp đặc biệt.</div>
                            </li>
                        </ul>
                        <p class="h5 fst-italic mt-4 fw-light">"Be Your Style — Hãy là chính bạn"</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 6. CTA --}}
        <section class="text-center section-spacer pb-5" data-aos="fade-up">
            <hr class="mb-5" style="opacity: 0.1;">
            <h3 class="h2 mb-4 fw-light">Sẵn sàng thay đổi diện mạo?</h3>
            <a href="{{ url('/products') }}" class="btn btn-dark btn-lg px-5 py-3 text-uppercase rounded-0" style="letter-spacing: 2px; font-size: 0.9rem;">
                Khám phá bộ sưu tập
            </a>
        </section>
    </div>

</main>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        AOS.init({
            once: true,
            mirror: false,
            offset: 100,
            duration: 800,
            easing: 'ease-out-cubic',
        });
    });
</script>
@endpush