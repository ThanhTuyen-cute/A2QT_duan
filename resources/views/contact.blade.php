@extends('app')

@section('title', 'LIÊN HỆ | A2QT')

@push('styles')

{{-- Tải thư viện AOS (cho animation cuộn) --}}
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endpush

@section('content')

{{-- PHẦN HERO MỚI ĐƯỢC CHÈN VÀO ĐÂY --}}
<section class="section-hero-lp" 
    data-aos="fade-down" 
    data-aos-duration="1500">
    {{-- Thay đổi ảnh và nội dung cho trang Liên hệ --}}
    <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}contact_1.jpg" 
    alt="banner_contact_us" 
    class="hero-bg-image"
    onerror="this.src='{{ env('SUPABASE_PRODUCT_BASE_URL') }}'">
    
    <div class="hero-content-lp">
        <h1 class="main-heading" style="font-size: 5rem">LIÊN HỆ</h1>
        <h2 class="sub-heading-lp">Chúng tôi luôn sẵn sàng lắng nghe bạn</h2>
    </div>
</section>

<div class="page-wrapper">
  
        <div class="contact-container"             
            data-aos="fade-right" 
            data-aos-duration="1500">

            <div class="info-section">
                <div>
                    <h1>Kết Nối Cùng A2QT</h1>
                    <p class="quote">
                        "Cảm ơn Quý khách đã tin tưởng mua sắm tại A2QT. Đội ngũ Chăm sóc Khách hàng của chúng tôi luôn sẵn sàng hỗ trợ Quý khách mọi vấn đề. Sự hài lòng của bạn là niềm vĩnh cửu của chúng tôi!"
                    </p>
                </div>
                <div class="contact-details">
                    <p><i class="fas fa-map-marker-alt"></i> 33 Vĩnh Viễn, Phường Vườn Lài, TP HCM</p>
                    <p><i class="fas fa-phone"></i> Hotline: 0123456789</p>
                    <p><i class="fas fa-envelope"></i> 23600273@kthcm.edu.vn</p>
                </div>
                <div class="social-follow">
                    <h4 style="margin-bottom: 15px;">Theo dõi chúng tôi</h4>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>
            </div>

            <div class="form-section">
                <form method="POST" action="{{ route('contact.send') }}">
                    @csrf 

                    {{-- Hiển thị thông báo thành công --}}
                    @if (session('success'))
                        <p class="form-message success">{{ session('success') }}</p>
                    @endif
                    
                    {{-- Hiển thị thông báo lỗi chung hoặc lỗi gửi mail --}}
                    @if ($errors->any() || session('error'))
                        <p class="form-message error">{{ session('error') ?: 'Vui lòng kiểm tra lại các trường bị lỗi.' }}</p>
                    @endif
                    
                    <div class="form-group name-group">
                        <div class="input-half">
                            <label for="ho">Họ</label>
                            <input type="text" id="ho" name="ho" value="{{ old('ho') }}" required>
                            @error('ho')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                        <div class="input-half">
                            <label for="ten">Tên</label>
                            <input type="text" id="ten" name="ten" value="{{ old('ten') }}" required>
                            @error('ten')<span class="error-text">{{ $message }}</span>@enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <div class="form-group">
                        <label for="phanhoi">Phản Hồi / Nội dung</label>
                        <textarea id="phanhoi" name="phanhoi" rows="6" required>{{ old('phanhoi') }}</textarea>
                        @error('phanhoi')<span class="error-text">{{ $message }}</span>@enderror
                    </div>

                    <button type="submit" id="submitBtn">GỬI TIN NHẮN</button>
                </form>
            </div>
        </div>
    </div>
    @endsection

{{-- JavaScript cho Animation (Lấy từ About Us) --}}
@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Khởi tạo thư viện AOS để kích hoạt animation khi cuộn
        AOS.init({
            once: true, // Animation chỉ chạy một lần khi người dùng cuộn tới
            mirror: false, // Ngăn không cho animation chạy lại khi cuộn lên
        });
    });
</script>
@endpush