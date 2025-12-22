<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Đăng ký - A2QT</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Auth CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/colors.css') }}">
</head>

<body>
    <div class="full-screen-container">
        {{-- Phần ảnh nền bên trái --}}
        <div class="background-image-container">
            <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}banner_login_1.jpg" 
                 alt="Background" 
                 class="fit-image"
                 style="filter: grayscale(100%);"> {{-- Thêm filter để ảnh cũng trắng đen --}}
                 >
        </div>

        {{-- Phần form bên phải --}}
        <div class="form-popup-container">
            {{-- Nút đóng --}}
            <a href="{{ url('/') }}" class="close-button">
                <i class="bi bi-x-lg"></i>
            </a>

            {{-- Header với logo --}}
            <div class="form-header">
                <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}logo.png"
                 alt="logo">
            </div>

            <div class="form-content-scroll">
                {{-- Tab chuyển đổi --}}
                <div class="auth-tabs-buttons">
                    <button class="auth-tab-button" onclick="window.location.href='{{ route('login') }}'">
                        ĐĂNG NHẬP
                    </button>
                    <button class="auth-tab-button active">
                        TẠO TÀI KHOẢN
                    </button>
                </div>

                <p class="proceed-text">PROCEED WITH</p>

                {{-- Nút Google --}}
                <div class="social-login-buttons">
                    <a href="{{ route('google.login') }}" class="social-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48">
                            <path fill="#4285F4" d="M44.5 20H24v8.5h11.8C34.7 33.4 33 37 30 39.7l6.8 5.4C42 41 45 35.5 45 28c0-2.3-.3-4.5-.7-6.5"/>
                            <path fill="#34A853" d="M24 45c6.3 0 11.6-2.1 15.3-5.7l-6.8-5.4C29.6 35.7 27 36.5 24 36.5c-5.2 0-9.6-3.5-11.2-8.3l-6.2 4.8C9 40.5 16 45 24 45"/>
                            <path fill="#FBBC05" d="M12.8 28.2c-.5-1.5-.8-3.1-.8-4.2s.3-2.7.8-4.2l-6.2-4.8C4.5 14.5 4 18.2 4 21.5c0 3.7.6 7.3 1.8 10.7l6.2-4.8"/>
                            <path fill="#EA4335" d="M24 11.5c3.6 0 6.6 1.4 8.7 3.3l6.2-6.2C34.046 6.053 29.268 4 24 4c-7.8 0-14.8 4.5-18 10.9l6.2 4.8C14.4 15 19 11.5 24 11.5"/>
                        </svg>
                        Google
                    </a>
                </div>

                {{-- Hiển thị lỗi nếu có --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul style="margin: 0; padding-left: 20px;">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form đăng ký --}}
                <form method="POST" action="{{ route('register.post') }}">
                    @csrf
                    
                    <div class="form-group">
                        <label class="form-label">
                            <span class="required">* </span>HỌ VÀ TÊN
                        </label>
                        <input type="text"
                               name="name"
                               class="form-control-custom @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               required>
                        @error('name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span class="required">* </span>EMAIL
                        </label>
                        <input type="email"
                               name="email"
                               class="form-control-custom @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span class="required">* </span>MẬT KHẨU
                        </label>
                        <input type="password"
                               name="password"
                               class="form-control-custom @error('password') is-invalid @enderror"
                               required>
                        @error('password')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <span class="required">* </span>XÁC NHẬN MẬT KHẨU
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               class="form-control-custom"
                               required>
                    </div>

                    <button type="submit" class="btn-submit-custom">TẠO TÀI KHOẢN</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>

