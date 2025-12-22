@extends('app')

@section('title', 'Chính sách Bảo mật')

@push('styles')
<style>
    body {
        background-color: #f9f9f9;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }
    
    @keyframes slideInLeft {
        from {
            opacity: 0;
            transform: translateX(-30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    @keyframes slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
    
    .policy-wrapper {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px 15px;
        animation: fadeIn 0.5s ease-out;
    }
    
    .policy-breadcrumb {
        background: #fff;
        padding: 15px 20px;
        margin-bottom: 20px;
        border-radius: 4px;
        font-size: 13px;
        color: #999;
        animation: fadeInUp 0.6s ease-out;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.3s ease;
    }
    
    .policy-breadcrumb:hover {
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    
    .policy-breadcrumb a {
        color: #999;
        text-decoration: none;
        transition: color 0.3s ease;
    }
    
    .policy-breadcrumb a:hover {
        color: #333;
    }
    
    .policy-container {
        display: flex;
        gap: 30px;
    }
    
    .policy-sidebar {
        width: 220px;
        flex-shrink: 0;
        background: #fff;
        padding: 20px 0;
        border-radius: 4px;
        height: fit-content;
        position: sticky;
        top: 100px;
        animation: slideInLeft 0.7s ease-out;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.3s ease;
    }
    
    .policy-sidebar:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .policy-sidebar a {
        display: block;
        padding: 12px 20px;
        color: #333;
        text-decoration: none;
        font-size: 14px;
        font-weight: 400;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-left: 3px solid transparent;
        position: relative;
        overflow: hidden;
    }
    
    .policy-sidebar a::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 0;
        background-color: #f5f5f5;
        transition: width 0.3s ease;
        z-index: -1;
    }
    
    .policy-sidebar a:hover::before {
        width: 100%;
    }
    
    .policy-sidebar a:hover {
        padding-left: 25px;
        color: #000;
    }
    
    .policy-sidebar a.active {
        font-weight: 700;
        color: #000;
        border-left-color: #000;
        background-color: #f9f9f9;
    }
    
    .policy-content {
        flex: 1;
        background: #fff;
        padding: 30px 40px;
        border-radius: 4px;
        border-left: 3px solid #e0e0e0;
        animation: slideInRight 0.7s ease-out;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        transition: box-shadow 0.3s ease;
    }
    
    .policy-content:hover {
        box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    .policy-content h1 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #000;
        animation: fadeInUp 0.8s ease-out;
    }
    
    .update-date {
        color: #999;
        font-size: 13px;
        margin-bottom: 30px;
        display: block;
        animation: fadeInUp 0.9s ease-out;
    }
    
    .policy-content h2 {
        font-size: 18px;
        font-weight: 700;
        margin-top: 30px;
        margin-bottom: 15px;
        color: #000;
        opacity: 0;
        animation: fadeInUp 1s ease-out forwards;
        transition: color 0.3s ease, transform 0.3s ease;
    }
    
    .policy-content h2:hover {
        color: #333;
        transform: translateX(5px);
    }
    
    .policy-content p {
        line-height: 1.7;
        margin-bottom: 15px;
        color: #333;
        font-size: 14px;
        text-align: justify;
        opacity: 0;
        animation: fadeInUp 1.1s ease-out forwards;
    }
    
    .policy-content ul {
        margin-left: 20px;
        margin-bottom: 15px;
        opacity: 0;
        animation: fadeInUp 1.2s ease-out forwards;
    }
    
    .policy-content ul li {
        margin-bottom: 8px;
        line-height: 1.7;
        color: #333;
        font-size: 14px;
        transition: transform 0.3s ease, color 0.3s ease;
    }
    
    .policy-content ul li:hover {
        transform: translateX(5px);
        color: #000;
    }
    
    .policy-content strong {
        font-weight: 600;
    }
    
    @media (max-width: 992px) {
        .policy-container {
            flex-direction: column;
        }
        
        .policy-sidebar {
            width: 100%;
            position: static;
            display: flex;
            overflow-x: auto;
            padding: 0;
        }
        
        .policy-sidebar a {
            white-space: nowrap;
            border-left: none;
            border-bottom: 3px solid transparent;
        }
        
        .policy-sidebar a.active {
            border-left: none;
            border-bottom-color: #000;
        }
        
        .policy-content {
            padding: 20px 25px;
        }
    }
</style>
@endpush

@section('content')
<div class="policy-wrapper">
    
    <div class="policy-breadcrumb">
        <a href="{{ route('home') }}">Trang chủ</a> > Hỗ trợ
    </div>
    
    <div class="policy-container">
        
        <div class="policy-sidebar">
            <a href="{{ route('policy.terms-of-use') }}">Điều khoản và điều kiện</a>
            <a href="{{ route('policy.terms-of-sale') }}">Điều khoản và điều kiện bán hàng</a>
            <a href="{{ route('policy.privacy') }}" class="active">Chính sách bảo mật</a>
            <a href="#">Chính sách đổi trả</a>
            <a href="#">Chính sách bảo hành</a>
            <a href="#">Chính sách khách hàng thân thiết</a>
            <a href="{{ route('contact.show') }}">Liên hệ</a>
            <a href="#">Trung tâm hỗ trợ</a>
        </div>

        <div class="policy-content">
            
            <h1>Chính sách Bảo mật</h1>
            <p class="update-date">Cập nhật lần cuối: tháng 12 3, 2024</p>

            <h2>1. Giới thiệu</h2>
            <p>Chúng tôi cam kết bảo vệ quyền riêng tư và thông tin cá nhân của bạn. Chính sách Bảo mật này giải thích cách chúng tôi thu thập, sử dụng, lưu trữ và bảo vệ thông tin của bạn khi bạn sử dụng website của chúng tôi.</p>

            <h2>2. Thông tin chúng tôi thu thập</h2>
            <p>Chúng tôi có thể thu thập các loại thông tin sau:</p>
            
            <p><strong>Thông tin cá nhân:</strong></p>
            <ul>
                <li>Họ và tên</li>
                <li>Địa chỉ email</li>
                <li>Số điện thoại</li>
                <li>Địa chỉ giao hàng</li>
                <li>Thông tin thanh toán</li>
            </ul>

            <p><strong>Thông tin tự động:</strong></p>
            <ul>
                <li>Địa chỉ IP</li>
                <li>Loại trình duyệt</li>
                <li>Thời gian truy cập</li>
                <li>Trang web bạn truy cập</li>
                <li>Cookies và công nghệ theo dõi tương tự</li>
            </ul>

            <h2>3. Cách chúng tôi sử dụng thông tin</h2>
            <p>Chúng tôi sử dụng thông tin của bạn cho các mục đích sau:</p>
            <ul>
                <li>Xử lý và giao hàng đơn hàng của bạn</li>
                <li>Gửi thông báo về đơn hàng và cập nhật giao hàng</li>
                <li>Cải thiện dịch vụ khách hàng</li>
                <li>Cá nhân hóa trải nghiệm mua sắm</li>
                <li>Gửi thông tin khuyến mãi (nếu bạn đồng ý)</li>
                <li>Phân tích và cải thiện website</li>
                <li>Phát hiện và ngăn chặn gian lận</li>
            </ul>

            <h2>4. Chia sẻ thông tin</h2>
            <p>Chúng tôi không bán hoặc cho thuê thông tin cá nhân của bạn cho bên thứ ba. Tuy nhiên, chúng tôi có thể chia sẻ thông tin với:</p>
            <ul>
                <li><strong>Đối tác vận chuyển:</strong> để giao hàng cho bạn</li>
                <li><strong>Nhà cung cấp dịch vụ thanh toán:</strong> để xử lý giao dịch</li>
                <li><strong>Cơ quan pháp luật:</strong> khi được yêu cầu theo quy định pháp luật</li>
            </ul>

            <h2>5. Bảo mật thông tin</h2>
            <p>Chúng tôi áp dụng các biện pháp bảo mật kỹ thuật và tổ chức để bảo vệ thông tin của bạn khỏi truy cập trái phép, mất mát hoặc tiết lộ, bao gồm:</p>
            <ul>
                <li>Mã hóa SSL/TLS cho các giao dịch</li>
                <li>Tường lửa và hệ thống bảo mật</li>
                <li>Kiểm soát truy cập nghiêm ngặt</li>
                <li>Đào tạo nhân viên về bảo mật</li>
            </ul>

            <h2>6. Cookies</h2>
            <p>Website của chúng tôi sử dụng cookies để cải thiện trải nghiệm người dùng. Cookies là các tệp văn bản nhỏ được lưu trữ trên thiết bị của bạn. Bạn có thể tắt cookies trong cài đặt trình duyệt, nhưng điều này có thể ảnh hưởng đến chức năng của website.</p>

            <h2>7. Quyền của bạn</h2>
            <p>Bạn có các quyền sau đối với thông tin cá nhân của mình:</p>
            <ul>
                <li>Quyền truy cập và xem thông tin</li>
                <li>Quyền chỉnh sửa thông tin không chính xác</li>
                <li>Quyền xóa thông tin</li>
                <li>Quyền từ chối nhận email marketing</li>
                <li>Quyền rút lại sự đồng ý</li>
            </ul>

            <h2>8. Lưu trữ thông tin</h2>
            <p>Chúng tôi chỉ lưu trữ thông tin của bạn trong thời gian cần thiết để thực hiện các mục đích đã nêu hoặc theo yêu cầu của pháp luật.</p>

            <h2>9. Thay đổi chính sách</h2>
            <p>Chúng tôi có thể cập nhật Chính sách Bảo mật này theo thời gian. Mọi thay đổi sẽ được đăng tải trên trang này với ngày cập nhật mới.</p>

            <h2>10. Liên hệ</h2>
            <p>Nếu bạn có câu hỏi về Chính sách Bảo mật hoặc muốn thực hiện quyền của mình, vui lòng liên hệ:</p>
            <ul>
                <li>Email: abexyz@gmail.com</li>
                <li>Điện thoại: +84 0000 9999 88</li>
                <li>Địa chỉ: 38 Vĩnh Viễn, Phường Vườn Lài, TP.HCM</li>
            </ul>

        </div>
    </div>
</div>
@endsection
