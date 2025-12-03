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

        {{-- Footer --}}
        @include('partials.footer')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    {{-- 1. LOAD APP.JS ĐẦU TIÊN (chứa định nghĩa updateCartCount) --}}
    <script src="{{ asset('assets/js/app.js') }}"></script>

    <!-- Custom scripts cho từng page -->
    @stack('scripts')

    {{-- CSS CHO FLASH MESSAGE CONTAINER --}}
    <style>
        .flash-message-container {
            position: fixed;
            top: 80px;       /* Dưới header (navbar thường cao ~70px) */
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;   /* Trên navbar (1030) */
            width: 90%;
            max-width: 600px;
            pointer-events: none; /* Cho phép click qua vùng trống */
        }

        /* Alert bên trong có thể click được */
        .flash-message-container .alert {
            margin-bottom: 0.5rem;
            pointer-events: auto;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            animation: slideDown 0.3s ease-out;
        }

        /* Animation xuất hiện */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Tự động ẩn sau 5 giây */
        .flash-message-container .alert {
            animation: slideDown 0.3s ease-out, fadeOut 0.5s ease-in 4.5s forwards;
        }

        @keyframes fadeOut {
            to {
                opacity: 0;
                transform: translateY(-10px);
            }
        }

        /* Responsive */
        @media (max-width: 576px) {
            .flash-message-container {
                width: 95%;
                top: 70px;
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