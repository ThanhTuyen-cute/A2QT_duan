@extends('app')

@section('content')

{{-- Hero Section với Gradient --}}
<div class="profile-hero">
    <div class="container">
        <div class="profile-hero-content">
            <div class="profile-avatar-large">
                {{-- Hiển thị Avatar --}}
                @if($user->avatar)
                    <img src="{{ $user->avatar }}" alt="{{ $user->name }}">
                @else
                    <div class="avatar-placeholder">
                        <i class="bi bi-person-fill"></i>
                    </div>
                @endif
            </div>
            <div class="profile-hero-info">
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->email }}</p>
            </div>
        </div>
    </div>
</div>

{{-- Main Content --}}
<div class="profile-main">
    <div class="container">
        <div class="row g-4">
            
            {{-- Sidebar Navigation --}}
            <div class="col-lg-3">
                <div class="profile-nav-card">
                    <div class="profile-nav-header">
                        <h5>Tài Khoản</h5>
                    </div>
                    <nav class="profile-nav">
                        <a href="{{ route('profile.index') }}" class="profile-nav-item active">
                            <i class="bi bi-person-fill"></i>
                            <span>Thông Tin Cá Nhân</span>
                        </a>
                        <a href="{{ route('orders.index') }}" class="profile-nav-item">
                            <i class="bi bi-bag-check-fill"></i>
                            <span>Đơn Hàng Của Tôi</span>
                        </a>
                        <a href="#" class="profile-nav-item">
                            <i class="bi bi-heart-fill"></i>
                            <span>Sản Phẩm Yêu Thích</span>
                        </a>
                        <a href="#" class="profile-nav-item">
                            <i class="bi bi-bell-fill"></i>
                            <span>Thông Báo</span>
                        </a>
                        <div class="profile-nav-divider"></div>
                        <a href="{{ route('logout') }}" class="profile-nav-item text-danger"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Đăng Xuất</span>
                        </a>
                    </nav>
                </div>
            </div>

            {{-- Main Content Area --}}
            <div class="col-lg-9">
                {{-- Info Card --}}
                <div class="profile-content-card">
                    <div class="profile-card-header">
                        <div>
                            <h3>Hồ Sơ Của Tôi</h3>
                            <p class="text-muted mb-0">Quản lý thông tin để bảo mật tài khoản</p>
                        </div>
                    </div>
                    
                    <div class="profile-card-body">
                        {{-- 
                            QUAN TRỌNG: Đã sửa action="#" thành route('profile.update') 
                            để form gửi dữ liệu đến đúng hàm update trong Controller 
                        --}}
                        <form action="{{ route('profile.update') }}" method="POST">
                            @csrf

                            {{-- Email Field --}}
                            <div class="profile-form-group">
                                <label class="profile-label">
                                    <i class="bi bi-envelope-fill"></i>
                                    Email
                                </label>
                                <div class="profile-input-wrapper">
                                    <input type="email" class="profile-input" value="{{ $user->email }}" disabled>
                                    <span class="profile-badge">Đã xác thực</span>
                                </div>
                                <small class="profile-help-text">Email không thể thay đổi</small>
                            </div>

                            {{-- Name Field --}}
                            <div class="profile-form-group">
                                <label class="profile-label">
                                    <i class="bi bi-person-fill"></i>
                                    Họ và Tên
                                </label>
                                <div class="profile-input-wrapper">
                                    <input type="text" class="profile-input" name="name" value="{{ old('name', $user->name) }}" placeholder="Nhập họ tên của bạn">
                                </div>
                            </div>

                            {{-- Phone Field --}}
                            <div class="profile-form-group">
                                <label class="profile-label">
                                    <i class="bi bi-phone-fill"></i>
                                    Số Điện Thoại
                                </label>
                                <div class="profile-input-wrapper">
                                    <input type="tel" class="profile-input" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Nhập số điện thoại">
                                </div>
                            </div>

                            {{-- Gender Field --}}
                            <div class="profile-form-group">
                                <label class="profile-label">
                                    <i class="bi bi-gender-ambiguous"></i>
                                    Giới Tính
                                </label>
                                <div class="profile-input-wrapper">
                                    <div class="profile-radio-group">
                                        <label class="profile-radio">
                                            <input type="radio" name="gender" value="male" {{ old('gender', $user->gender) == 'male' ? 'checked' : '' }}>
                                            <span>Nam</span>
                                        </label>
                                        <label class="profile-radio">
                                            <input type="radio" name="gender" value="female" {{ old('gender', $user->gender) == 'female' ? 'checked' : '' }}>
                                            <span>Nữ</span>
                                        </label>
                                        <label class="profile-radio">
                                            <input type="radio" name="gender" value="other" {{ old('gender', $user->gender) == 'other' ? 'checked' : '' }}>
                                            <span>Khác</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            {{-- Birthday Field --}}
                            <div class="profile-form-group">
                                <label class="profile-label">
                                    <i class="bi bi-calendar-fill"></i>
                                    Ngày Sinh
                                </label>
                                <div class="profile-input-wrapper">
                                    <input type="date" class="profile-input" name="birthday" value="{{ old('birthday', $user->birthday) }}">
                                </div>
                            </div>

                            {{-- Submit Button --}}
                            <div class="profile-form-actions">
                                <button type="submit" class="profile-btn-primary">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Lưu Thay Đổi
                                </button>
                                <button type="reset" class="profile-btn-secondary">
                                    Hủy
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- Security Card --}}
                <div class="profile-content-card mt-4">
                    <div class="profile-card-header">
                        <div>
                            <h3>Bảo Mật</h3>
                            <p class="text-muted mb-0">Quản lý mật khẩu và bảo mật tài khoản</p>
                        </div>
                    </div>
                    
                    <div class="profile-card-body">
                        <div class="profile-security-item">
                            <div class="profile-security-info">
                                <i class="bi bi-lock-fill"></i>
                                <div>
                                    <h5>Mật Khẩu</h5>
                                    <p>Cập nhật mật khẩu thường xuyên để bảo vệ tài khoản</p>
                                </div>
                            </div>
                            <button type="button" class="profile-btn-outline" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                                Thay Đổi
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Logout Form --}}
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

{{-- MODAL ĐỔI MẬT KHẨU --}}
<div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
            
            {{-- Header --}}
            <div class="modal-header" style="border-bottom: 1px solid #eee; padding: 1.5rem;">
                <h5 class="modal-title" style="font-family: 'Lora', serif; font-weight: 700;">Đổi Mật Khẩu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            {{-- Form Body --}}
            <form action="{{ route('profile.password.update') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2rem;">
                    
                    {{-- Mật khẩu hiện tại --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem;">Mật khẩu hiện tại</label>
                        <input type="password" name="current_password" class="form-control" required 
                               style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                        @error('current_password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Mật khẩu mới --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem;">Mật khẩu mới</label>
                        <input type="password" name="password" class="form-control" required
                               style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Xác nhận mật khẩu mới --}}
                    <div class="mb-3">
                        <label class="form-label" style="font-weight: 600; font-size: 0.9rem;">Nhập lại mật khẩu mới</label>
                        <input type="password" name="password_confirmation" class="form-control" required
                               style="padding: 12px; border-radius: 8px; border: 1px solid #ddd;">
                    </div>
                </div>

                {{-- Footer --}}
                <div class="modal-footer" style="border-top: 1px solid #eee; padding: 1.5rem;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" 
                            style="padding: 10px 20px; border-radius: 8px; font-weight: 600;">Hủy</button>
                    <button type="submit" class="btn btn-dark" 
                            style="background: var(--color-brand-dark); border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600;">
                        Lưu Mật Khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


{{-- Script để hiển thị lại Modal nếu có lỗi (UX tốt hơn) --}}
@if($errors->has('current_password') || $errors->has('password'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('changePasswordModal'));
            myModal.show();
        });
    </script>
@endif

@endsection

@push('styles')
<style>
    /* ========================================= */
    /* PROFILE PAGE STYLES */
    /* ========================================= */

    /* Hero Section */
    .profile-hero {
        background:  var(--color-brand-dark);
        padding: 4rem 0 3rem;
        margin-bottom: 3rem;
    }

    .profile-hero-content {
        display: flex;
        align-items: center;
        gap: 2rem;
    }

    .profile-avatar-large {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        border: 4px solid rgba(255, 255, 255, 0.2);
        background: rgba(255, 255, 255, 0.1);
    }

    .profile-avatar-large img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .avatar-placeholder {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-placeholder i {
        font-size: 60px;
        color: rgba(255, 255, 255, 0.5);
    }

    .profile-hero-info h1 {
        color: var(--color-white);
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        font-family: 'Lora', serif;
    }

    .profile-hero-info p {
        color: rgba(255, 255, 255, 0.7);
        margin: 0;
    }

    /* Main Section */
    .profile-main {
        padding: 0 0 4rem;
    }

    /* Navigation Card */
    .profile-nav-card {
        background: var(--color-white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    }

    .profile-nav-header {
        padding: 1.5rem;
        background: var(--color-brand-light);
        border-bottom: 1px solid var(--color-border);
    }

    .profile-nav-header h5 {
        margin: 0;
        font-weight: 600;
        font-size: 1.1rem;
        font-family: 'Lora', serif;
    }

    .profile-nav {
        padding: 0.5rem;
    }

    .profile-nav-item {
        display: flex;
        align-items: center;
        gap: 1rem;
        padding: 1rem 1.25rem;
        color: var(--color-text);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.2s ease;
        font-weight: 500;
        margin-bottom: 0.25rem;
    }

    .profile-nav-item i {
        font-size: 1.2rem;
        width: 24px;
        text-align: center;
    }

    .profile-nav-item:hover {
        background: var(--color-brand-light);
        color: var(--color-brand-dark);
        transform: translateX(5px);
    }

    .profile-nav-item.active {
        background: var(--color-brand-dark);
        color: var(--color-white);
    }

    .profile-nav-item.active:hover {
        transform: translateX(0);
    }

    .profile-nav-divider {
        height: 1px;
        background: var(--color-border);
        margin: 0.5rem 0;
    }

    .profile-nav-item.text-danger:hover {
        background: #dc35451a;
        color: var(--color-danger);
    }

    /* Content Card */
    .profile-content-card {
        background: var(--color-white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    }

    .profile-card-header {
        padding: 2rem;
        border-bottom: 1px solid var(--color-border);
    }

    .profile-card-header h3 {
        margin: 0 0 0.25rem 0;
        font-size: 1.5rem;
        font-weight: 600;
        font-family: 'Lora', serif;
        color: var(--color-text);
    }

    .profile-card-body {
        padding: 2rem;
    }

    /* Form Styles */
    .profile-form-group {
        margin-bottom: 2rem;
    }

    .profile-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: var(--color-text);
        font-size: 0.95rem;
    }

    .profile-label i {
        color: var(--color-text-light);
    }

    .profile-input-wrapper {
        position: relative;
    }

    .profile-input {
        width: 100%;
        padding: 0.875rem 1.25rem;
        border: 2px solid var(--color-border);
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.2s ease;
        background: var(--color-brand-light);
    }

    .profile-input:focus {
        outline: none;
        border-color: var(--color-brand-dark);
        background: var(--color-white);
    }

    .profile-input:disabled {
        background: var(--color-border);
        cursor: not-allowed;
    }

    .profile-badge {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: var(--color-success);
        color: var(--color-white);
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .profile-help-text {
        display: block;
        margin-top: 0.5rem;
        color: var(--color-text-light);
        font-size: 0.875rem;
    }

    /* Radio Group */
    .profile-radio-group {
        display: flex;
        gap: 1.5rem;
    }

    .profile-radio {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        cursor: pointer;
        padding: 0.75rem 1.25rem;
        border: 2px solid var(--color-border);
        border-radius: 8px;
        background: var(--color-brand-light);
        transition: all 0.2s ease;
        margin: 0;
    }

    .profile-radio:hover {
        border-color: var(--color-brand-dark);
    }

    .profile-radio input:checked + span {
        font-weight: 600;
    }

    /* Form Actions */
    .profile-form-actions {
        display: flex;
        gap: 1rem;
        padding-top: 1rem;
        border-top: 1px solid var(--color-border);
        margin-top: 2rem;
    }

    .profile-btn-primary {
        padding: 0.875rem 2rem;
        background: var(--color-brand-dark);
        color: var(--color-white);
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
    }

    .profile-btn-primary:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }

    .profile-btn-secondary {
        padding: 0.875rem 2rem;
        background: var(--color-white);
        color: var(--color-text-light);
        border: 2px solid var(--color-border);
        border-radius: 8px;
        font-weight: 600;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .profile-btn-secondary:hover {
        border-color: var(--color-text-light);
        color: var(--color-text);
    }

    /* Security Items */
    .profile-security-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.5rem;
        border: 2px solid var(--color-border);
        border-radius: 8px;
        margin-bottom: 1rem;
        transition: all 0.2s ease;
    }

    .profile-security-item:hover {
        border-color: var(--color-brand-dark);
    }

    .profile-security-info {
        display: flex;
        gap: 1.25rem;
        align-items: center;
    }

    .profile-security-info i {
        font-size: 2rem;
        color: var(--color-brand-dark);
    }

    .profile-security-info h5 {
        margin: 0 0 0.25rem 0;
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--color-text);
    }

    .profile-security-info p {
        margin: 0;
        color: var(--color-text-light);
        font-size: 0.9rem;
    }

    .profile-btn-outline {
        padding: 0.625rem 1.5rem;
        background: var(--color-white);
        color: var(--color-brand-dark);
        border: 2px solid var(--color-brand-dark);
        border-radius: 8px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .profile-btn-outline:hover {
        background: var(--color-brand-dark);
        color: var(--color-white);
    }

    /* Responsive */
    @media (max-width: 991px) {
        .profile-hero-content {
            flex-direction: column;
            text-align: center;
        }

        .profile-nav-card {
            margin-bottom: 2rem;
        }

        .profile-radio-group {
            flex-direction: column;
        }

        .profile-form-actions {
            flex-direction: column;
        }

        .profile-btn-primary,
        .profile-btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush