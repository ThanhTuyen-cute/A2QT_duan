<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt lại mật khẩu - A2QT</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/colors.css') }}">

    <style>
        /* ========================================= */
        /* OVERRIDE BLACK & WHITE THEME FOR RESET PW */
        /* ========================================= */
        :root {
            --bw-black: #000000;
            --bw-gray: #333333;
            --bw-light-gray: #f4f4f4;
            --bw-border: #e0e0e0;
        }

        /* Thay đổi màu header */
        .form-header {
            background-color: var(--bw-black) !important;
        }
        
        /* Thay đổi nút bấm */
        .btn-submit-custom {
            background: var(--bw-black) !important;
            border-color: var(--bw-black) !important;
            color: #fff !important;
        }
        .btn-submit-custom:hover {
            background: var(--bw-gray) !important;
            transform: translateY(-1px);
        }

        /* Input focus */
        .form-control-custom:focus {
            border-color: var(--bw-black) !important;
            box-shadow: 0 0 0 0.2rem rgba(0, 0, 0, 0.1) !important;
        }

        /* Link quay lại */
        .back-to-login {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--bw-gray);
            text-decoration: none;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .back-to-login:hover {
            color: var(--bw-black);
            font-weight: 600;
        }

        /* Step Indicator (Opsional: Hiển thị bước) */
        .step-dots {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-bottom: 25px;
        }
        .step-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--bw-border);
        }
        .step-dot.active {
            background-color: var(--bw-black);
            width: 20px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="full-screen-container">
        {{-- Phần ảnh nền bên trái (Vẫn giữ logic cũ) --}}
        <div class="background-image-container">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_login_1.jpg" 
                 alt="Background" 
                 class="fit-image"
                 style="filter: grayscale(100%);"> {{-- Thêm filter để ảnh cũng trắng đen --}}
        </div>

        {{-- Phần form bên phải --}}
        <div class="form-popup-container">
            {{-- Nút đóng --}}
            <a href="{{ url('/') }}" class="close-button">
                <i class="bi bi-x-lg"></i>
            </a>

            {{-- Header --}}
            <div class="form-header">
                <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}logo.png" alt="logo" style="filter: brightness(0) invert(1);"> 
                {{-- Logo chuyển sang trắng cho nổi trên nền đen --}}
            </div>

            <div class="form-content-scroll">
                
                {{-- Tiêu đề bước --}}
                <div style="text-align: center; margin: 20px 0;">
                    <h2 style="font-size: 1.5rem; font-weight: 600; text-transform: uppercase;">
                        @if($step == 1) Quên mật khẩu @endif
                        @if($step == 2) Xác thực OTP @endif
                        @if($step == 3) Đặt lại mật khẩu @endif
                    </h2>
                    <p style="font-size: 0.9rem; color: #666; margin-top: 5px;">
                        @if($step == 1) Nhập email để nhận mã xác thực @endif
                        @if($step == 2) Nhập mã 6 số đã được gửi tới email của bạn @endif
                        @if($step == 3) Vui lòng nhập mật khẩu mới @endif
                    </p>
                </div>

                {{-- Dấu chấm hiển thị bước --}}
                <div class="step-dots">
                    <div class="step-dot {{ $step >= 1 ? 'active' : '' }}"></div>
                    <div class="step-dot {{ $step >= 2 ? 'active' : '' }}"></div>
                    <div class="step-dot {{ $step >= 3 ? 'active' : '' }}"></div>
                </div>

                {{-- Thông báo lỗi/thành công --}}
                @if (session('success'))
                    <div class="alert alert-success" style="position: relative; left: 0; transform: none; width: 100%; margin-bottom: 15px;">
                        {{ session('success') }}
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                {{-- ================= FORM BƯỚC 1: NHẬP EMAIL ================= --}}
                @if($step == 1)
                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label"><span class="required">* </span>EMAIL CỦA BẠN</label>
                        <input type="email" name="email" class="form-control-custom" required autofocus placeholder="name@example.com">
                    </div>
                    <button type="submit" class="btn-submit-custom">GỬI MÃ OTP</button>
                </form>
                @endif

                {{-- ================= FORM BƯỚC 2: NHẬP OTP ================= --}}
                @if($step == 2)
                <form method="POST" action="{{ route('password.verify.post') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label"><span class="required">* </span>NHẬP MÃ OTP</label>
                        <input type="text" name="otp" class="form-control-custom" required autofocus maxlength="6" style="letter-spacing: 5px; text-align: center; font-size: 1.2rem;">
                    </div>
                    
                    <button type="submit" class="btn-submit-custom">XÁC NHẬN</button>
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <span style="font-size: 0.85rem; color: #666;">Chưa nhận được mã?</span>
                        <a href="{{ route('password.request') }}" style="font-size: 0.85rem; color: #000; text-decoration: underline; font-weight: bold;">Gửi lại</a>
                    </div>
                </form>
                @endif

                {{-- ================= FORM BƯỚC 3: ĐỔI PASSWORD ================= --}}
                @if($step == 3)
                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <div class="form-group">
                        <label class="form-label"><span class="required">* </span>MẬT KHẨU MỚI</label>
                        <input type="password" name="password" class="form-control-custom" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label"><span class="required">* </span>XÁC NHẬN MẬT KHẨU</label>
                        <input type="password" name="password_confirmation" class="form-control-custom" required>
                    </div>

                    <button type="submit" class="btn-submit-custom">HOÀN TẤT & ĐĂNG NHẬP</button>
                </form>
                @endif

                <a href="{{ route('login') }}" class="back-to-login">
                    <i class="bi bi-arrow-left"></i> Quay lại đăng nhập
                </a>

            </div>
        </div>
    </div>
</body>
</html>