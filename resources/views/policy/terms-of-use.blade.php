@extends('app')

@section('title', 'Điều khoản và Điều kiện Sử dụng')

@push('styles')
<style>
    body {
        background-color: #f9f9f9;
    }
    
    /* ANIMATIONS */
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
    
    .policy-content a {
        color: #0066cc;
        text-decoration: none;
        transition: color 0.3s ease;
        position: relative;
    }
    
    .policy-content a::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: #0066cc;
        transition: width 0.3s ease;
    }
    
    .policy-content a:hover::after {
        width: 100%;
    }
    
    .policy-content a:hover {
        color: #0052a3;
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
    
    @media (max-width: 576px) {
        .policy-content {
            padding: 20px;
        }
        
        .policy-content h1 {
            font-size: 24px;
        }
        
        .policy-content h2 {
            font-size: 16px;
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
            <a href="{{ route('policy.terms-of-use') }}" class="active">Điều khoản và điều kiện</a>
            <a href="{{ route('policy.terms-of-sale') }}">Điều khoản và điều kiện bán hàng</a>
            <a href="{{ route('policy.privacy') }}">Chính sách bảo mật</a>
            <a href="#">Chính sách đổi trả</a>
            <a href="#">Chính sách bảo hành</a>
            <a href="#">Chính sách khách hàng thân thiết</a>
            <a href="{{ route('contact.show') }}">Liên hệ</a>
            <a href="#">Trung tâm hỗ trợ</a>
        </div>

        <div class="policy-content">
        
        <h1>Điều khoản và Điều kiện Sử dụng</h1>
        <p class="update-date">Cập nhật lần cuối: tháng 12 3, 2024</p>

        <h2>1. Quyền sử dụng và truy cập website</h2>
        <p>Chào mừng bạn đến với website www.routine.vn. Bằng cách sử dụng website, bạn vui lòng Chấp nhận và Đồng ý tuân theo tất cả các quy định được nêu trong văn bản. Các điều khoản có thể được điều chỉnh, cập nhật bởi Routine tùy từng thời điểm mà không thông báo trước, vì vậy hãy kiểm tra thường xuyên để biết những thay đổi mới đối với Điều Khoản Sử Dụng. Vui lòng hiểu rằng nếu bạn từ chối chấp thuận Điều Khoản Sử Dụng, bạn sẽ không thể sử dụng hoặc mua bất cứ sản phẩm nào trên website.</p>
        
        <p>Website chỉ dành cho mục đích sử dụng thông tin cá nhân của Quý khách trong việc giao dịch mua và bán, bao gồm xem, cung cấp thông tin cho website, tải xuống thông tin sản phẩm. Bạn cũng có thể phải tuân theo Điều Khoản Sử Dụng bổ sung áp dụng cho một số phần nhất định của website. Routine có thể chấm dứt Điều Khoản Sử Dụng và từ chối bạn truy cập vào website bất cứ lúc nào và không cần thông báo nếu phát hiện Khách hàng không tuân thủ hoặc vi phạm các điều khoản trong Điều Khoản Sử Dụng này.</p>
        
        <h2>2. Sản phẩm của Routine</h2>
        <p>Routine nỗ lực để cung cấp các các thông tin mô tả sản phẩm là chính xác nhất có thể. Tuy nhiên, Routine không đảm bảo rằng tất cả cả mô tả sản phẩm hoặc nội dung khác trên Website là hoàn toàn chính xác, đôi lúc chúng tôi vẫn có thể xảy ra những sai sót. Đặc biệt, về "Hướng dẫn chọn size sản phẩm" cũng như các mô tả khác trên các mô tả khác trên website chỉ mang tính chất tham khảo. Tuy nhiên, Routine sẽ cố gắng hiển thị chính xác các thông tin về đặc tính sản phẩm, bao gồm màu sắc, chất liệu, kiểu dáng và cách chăm sóc, bảo quản sản phẩm.</p>
        
        <p>Cũng với đó, màu sắc hiển thị trên Website có thể khác so với màu thực tế, phụ thuộc vào thiết bị và màn hình của bạn, đồng thời còn bị ảnh hưởng bởi không gian chụp màu và sản phẩm so với thực tế, từ đó tăng thời gian so sánh nhau không mang tính chất đối chiếu hoàn hảo.</p>
        
        <h2>3. Tài khoản người dùng</h2>
        <p>Để sử dụng một số tính năng của Website, bạn có thể cần tạo tài khoản. Bạn cam kết rằng:</p>
        <ul>
            <li>Thông tin bạn cung cấp là chính xác, đầy đủ và cập nhật</li>
            <li>Bạn chịu trách nhiệm bảo mật thông tin tài khoản và mật khẩu</li>
            <li>Bạn chịu trách nhiệm về mọi hoạt động diễn ra dưới tài khoản của mình</li>
            <li>Bạn sẽ thông báo ngay cho chúng tôi nếu phát hiện bất kỳ vi phạm bảo mật nào</li>
        </ul>

        <h2>4. Quyền sở hữu trí tuệ</h2>
        <p>Tất cả nội dung trên Website, bao gồm nhưng không giới hạn ở văn bản, hình ảnh, logo, biểu tượng, video và phần mềm, đều thuộc quyền sở hữu của Routine hoặc các bên cấp phép. Bạn không được sao chép, phân phối, sửa đổi hoặc sử dụng bất kỳ nội dung nào mà không có sự cho phép bằng văn bản từ chúng tôi.</p>

        <h2>5. Hành vi bị cấm</h2>
        <p>Khi sử dụng Website, bạn đồng ý không thực hiện các hành vi sau:</p>
        <ul>
            <li>Vi phạm bất kỳ luật pháp hoặc quy định nào</li>
            <li>Xâm phạm quyền của người khác</li>
            <li>Gửi hoặc truyền tải bất kỳ nội dung bất hợp pháp, có hại, đe dọa, lạm dụng, quấy rối, phỉ báng, thô tục, khiêu dâm hoặc xâm phạm quyền riêng tư</li>
            <li>Sử dụng bất kỳ robot, spider, hoặc thiết bị tự động khác để truy cập Website</li>
            <li>Can thiệp hoặc làm gián đoạn hoạt động của Website</li>
        </ul>

        <h2>6. Giới hạn trách nhiệm</h2>
        <p>Routine không chịu trách nhiệm về bất kỳ thiệt hại trực tiếp, gián tiếp, ngẫu nhiên, đặc biệt hoặc hậu quả nào phát sinh từ việc sử dụng hoặc không thể sử dụng Website, bao gồm nhưng không giới hạn ở mất dữ liệu, mất lợi nhuận hoặc gián đoạn kinh doanh.</p>

        <h2>7. Thay đổi điều khoản</h2>
        <p>Chúng tôi có quyền sửa đổi các Điều khoản này bất kỳ lúc nào. Các thay đổi sẽ có hiệu lực ngay khi được đăng tải trên Website. Việc bạn tiếp tục sử dụng Website sau khi có thay đổi đồng nghĩa với việc bạn chấp nhận các điều khoản mới.</p>

        <h2>8. Liên hệ</h2>
        <p>Nếu bạn có bất kỳ câu hỏi nào về Điều khoản và Điều kiện này, vui lòng liên hệ với chúng tôi qua:</p>
        <ul>
            <li>Email: abexyz@gmail.com</li>
            <li>Điện thoại: +84 0000 9999 88</li>
            <li>Địa chỉ: 38 Vĩnh Viễn, Phường Vườn Lài, TP.HCM</li>
        </ul>

        </div>
    </div>
</div>
@endsection
