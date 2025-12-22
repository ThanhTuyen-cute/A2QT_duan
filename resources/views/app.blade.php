<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'A2QT Shop') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/colors.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/adaptive-responsive.css') }}">
    <!-- Custom styles cho từng page -->
    @stack('styles')

    <!-- ✨ SUPABASE JS CLIENT -->
    <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
    
    <script>
        // Khởi tạo Supabase Client
        const supabaseUrl = '{{ env("SUPABASE_URL") }}';
        const supabaseKey = '{{ env("SUPABASE_ANON_KEY") }}'; // Dùng anon key, KHÔNG phải service key
        const supabase = window.supabase.createClient(supabaseUrl, supabaseKey);
    </script>

    <style>
    /* CSS để cố định vị trí icon ở góc dưới bên phải */
    .chatbot-icon {
        position: fixed; /* Cố định vị trí trên màn hình */
        bottom: 20px; /* Cách đáy 20px */
        right: 20px; /* Cách lề phải 20px */
        z-index: 1000; /* Đảm bảo nó nổi trên mọi thứ */
        cursor: pointer; /* Thay đổi con trỏ thành bàn tay khi di chuột */
        width: 60px; /* Kích thước icon */
        height: 60px;
        border-radius: 50%; /* Làm tròn thành hình tròn */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); /* Tạo bóng */
        transition: transform 0.2s; /* Tạo hiệu ứng chuyển động */
    }

    .chatbot-icon:hover {
        transform: scale(1.05); /* Phóng to nhẹ khi di chuột */
    }

    /* CSS cho khung chat (Ban đầu ẩn đi) */
    .chatbot-frame {
        position: fixed;
        bottom: 90px;
        right: 20px;
        width: 380px; /* Chiều rộng khung chat */
        height: 500px; /* Chiều cao khung chat */
        z-index: 999;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.4);
        overflow: hidden;
        display: none; /* Rất quan trọng: Ban đầu ẩn khung chat đi */
    }
</style>
    
</head>

<body>
    <div id="app">
       
        {{-- GOM TẤT CẢ FLASH MESSAGES VÀO ĐÂY --}}
        <div class="flash-message-container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {!! session('success') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    {!! session('error') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2"></i>
                    {!! session('warning') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    {!! session('info') !!}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>

        {{-- Header --}}
        @include('partials.header')
        
        {{-- Main Content --}}
        <main>
            @yield('content')
        </main>

        <img 
            src="{{ asset('assets/imgs/iconchat.png') }}"
            alt="Chatbot Icon" 
            class="chatbot-icon" 
            id="chatIcon"
            style="filter: grayscale(100%);"> {{-- Thêm filter để ảnh cũng trắng đen --}}
        

        <div class="chatbot-frame" id="chatFrame">
            <iframe 
                src="http://localhost:8501" 
                style="width: 100%; height: 100%; border: none;"
                title="Daily Style Chatbot"
            ></iframe>
        </div>

        {{-- Footer --}}
        @include('partials.footer')
    </div>

    <script>
    const chatIcon = document.getElementById('chatIcon');
    const chatFrame = document.getElementById('chatFrame');

    chatIcon.addEventListener('click', () => {
        // Toggle: Nếu đang ẩn thì hiện ra, nếu đang hiện thì ẩn đi
        const isHidden = chatFrame.style.display === 'none' || chatFrame.style.display === '';
        
        if (isHidden) {
            chatFrame.style.display = 'block'; // Hiển thị khung chat
        } else {
            chatFrame.style.display = 'none'; // Ẩn khung chat
        }
    });
</script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- 1. LOAD APP.JS ĐẦU TIÊN (chứa định nghĩa updateCartCount) --}}
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <!-- Custom scripts cho từng page -->
    @stack('scripts')

    {{-- CSS CHO FLASH MESSAGE CONTAINER --}}
    <style>
        :root {
        /* Sử dụng biến từ colors.css */
        --danger-color: var(--color-danger, #dc3545);
        --success-color: var(--color-success, #198754);
        --warning-color: var(--color-warning, #ffc107);
    }

    /* Container ở góc phải màn hình */
    .flash-message-container {
        position: fixed;
        top: 90px;        /* Giống toast notification */
        left: 20px;       /* Góc phải */
        z-index: 9999;     /* Trên cùng */
        width: auto;
        max-width: 400px;
        pointer-events: none;
    }

    /* Alert style giống toast */
    .flash-message-container .alert {
        margin-bottom: 10px;
        pointer-events: auto;
        padding: 15px 25px;
        border-radius: 0;  /* Vuông như toast */
        border: none;      /* Bỏ border mặc định */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        font-weight: 500;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
       
    }

    /* Màu cho từng loại alert */
    .flash-message-container .alert-success {
        background: var(--success-color);
    }

    .flash-message-container .alert-danger {
        background: var(--danger-color);
    }

    .flash-message-container .alert-warning {
        background: var(--warning-color);
        color: #000; /* Chữ đen cho warning */
    }

    .flash-message-container .alert-info {
        background: var(--info-color);
    }

    /* Icon và nút đóng màu trắng */
    .flash-message-container .alert i {
        font-size: 1.1rem;
    }

    .flash-message-container .btn-close {
        filter: brightness(0) invert(1); /* Làm nút X thành màu trắng */
        opacity: 0.8;
        margin-left: 45px;
    }

    .flash-message-container .btn-close:hover {
        opacity: 1;
    }



    /* Animation trượt ra bên phải khi tắt */
    @keyframes fadeOutRight {
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }

    /* Responsive cho mobile */
    @media (max-width: 576px) {
        .flash-message-container {
            top: 80px;
            right: 10px;
            left: 10px;
            max-width: calc(100% - 20px);
        }

        .flash-message-container .alert {
            padding: 12px 15px;
            font-size: 0.9rem;
        }
    }
    </style>

    {{-- JAVASCRIPT TỰ ĐỘNG ẨN THÔNG BÁO --}}
    <script>
        // Tự động ẩn alert sau 5 giây
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.flash-message-container .alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }, 5000); // 5 giây
            });
        });
    </script>
</body>
</html>