@extends('app')

@section('title', 'Điều khoản và Điều kiện Bán hàng')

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
            <a href="{{ route('policy.terms-of-sale') }}" class="active">Điều khoản và điều kiện bán hàng</a>
            <a href="{{ route('policy.privacy') }}">Chính sách bảo mật</a>
            <a href="#">Chính sách đổi trả</a>
            <a href="#">Chính sách bảo hành</a>
            <a href="#">Chính sách khách hàng thân thiết</a>
            <a href="{{ route('contact.show') }}">Liên hệ</a>
            <a href="#">Trung tâm hỗ trợ</a>
        </div>

        <div class="policy-content">
            
            <h1>Điều khoản và Điều kiện Bán hàng</h1>
            <p class="update-date">Cập nhật lần cuối: tháng 12 3, 2024</p>

            <h2>1. Giới thiệu</h2>
            <p>Các Điều khoản và Điều kiện Bán hàng này áp dụng cho tất cả các giao dịch mua bán sản phẩm trên website của chúng tôi. Bằng việc đặt hàng, bạn đồng ý tuân thủ các điều khoản này.</p>

            <h2>2. Quy trình đặt hàng</h2>
            <p>Khi bạn đặt hàng trên website, bạn đang gửi một đề nghị mua hàng. Chúng tôi sẽ gửi email xác nhận đơn hàng, tuy nhiên email này chỉ là xác nhận rằng chúng tôi đã nhận được đơn hàng của bạn, chứ không phải là xác nhận chấp nhận đề nghị mua hàng.</p>
            
            <p>Hợp đồng mua bán chỉ được hình thành khi chúng tôi gửi email xác nhận giao hàng hoặc khi sản phẩm được giao cho bạn, tùy theo điều kiện nào xảy ra trước.</p>

            <h2>3. Giá cả và thanh toán</h2>
            <p>Tất cả giá cả được hiển thị trên website đã bao gồm thuế VAT (nếu có). Chúng tôi có quyền thay đổi giá bất kỳ lúc nào mà không cần thông báo trước, tuy nhiên điều này sẽ không ảnh hưởng đến các đơn hàng đã được xác nhận.</p>
            
            <p>Chúng tôi chấp nhận các hình thức thanh toán sau:</p>
            <ul>
                <li>Thanh toán khi nhận hàng (COD)</li>
                <li>Chuyển khoản ngân hàng</li>
                <li>Thẻ tín dụng/ghi nợ</li>
                <li>Ví điện tử (Momo, ZaloPay, VNPay...)</li>
            </ul>

            <h2>4. Giao hàng</h2>
            <p>Chúng tôi sẽ cố gắng giao hàng trong thời gian ước tính được thông báo khi đặt hàng. Tuy nhiên, thời gian giao hàng có thể thay đổi tùy thuộc vào:</p>
            <ul>
                <li>Địa điểm giao hàng</li>
                <li>Tình trạng sẵn có của sản phẩm</li>
                <li>Các yếu tố bất khả kháng (thời tiết, thiên tai...)</li>
            </ul>
            
            <p>Phí vận chuyển sẽ được tính dựa trên địa chỉ giao hàng và tổng giá trị đơn hàng. Miễn phí vận chuyển cho đơn hàng từ 500.000đ trở lên trong nội thành TP.HCM.</p>

            <h2>5. Kiểm tra hàng hóa</h2>
            <p>Khi nhận hàng, bạn có trách nhiệm kiểm tra:</p>
            <ul>
                <li>Tình trạng bên ngoài của bao bì</li>
                <li>Số lượng sản phẩm</li>
                <li>Tình trạng sản phẩm (màu sắc, kích cỡ, chất lượng)</li>
            </ul>
            
            <p>Nếu phát hiện bất kỳ vấn đề nào, vui lòng từ chối nhận hàng và liên hệ ngay với chúng tôi trong vòng 24 giờ.</p>

            <h2>6. Chính sách đổi trả</h2>
            <p>Bạn có thể đổi/trả sản phẩm trong vòng 7 ngày kể từ ngày nhận hàng nếu:</p>
            <ul>
                <li>Sản phẩm còn nguyên tem, mác, chưa qua sử dụng</li>
                <li>Sản phẩm bị lỗi do nhà sản xuất</li>
                <li>Giao sai sản phẩm, sai màu sắc, kích cỡ</li>
            </ul>
            
            <p>Các trường hợp không được đổi/trả:</p>
            <ul>
                <li>Sản phẩm đã qua sử dụng, giặt tẩy</li>
                <li>Sản phẩm bị hư hỏng do lỗi của người mua</li>
                <li>Sản phẩm thuộc chương trình khuyến mãi đặc biệt (trừ lỗi sản xuất)</li>
                <li>Sản phẩm không còn tem, mác, hóa đơn</li>
            </ul>

            <h2>7. Hoàn tiền</h2>
            <p>Trong trường hợp đơn hàng bị hủy hoặc sản phẩm được trả lại, chúng tôi sẽ hoàn tiền theo các hình thức:</p>
            <ul>
                <li>Chuyển khoản ngân hàng (trong vòng 5-7 ngày làm việc)</li>
                <li>Hoàn tiền vào ví điện tử (trong vòng 3-5 ngày làm việc)</li>
                <li>Phiếu mua hàng (áp dụng ngay lập tức)</li>
            </ul>

            <h2>8. Bảo hành sản phẩm</h2>
            <p>Các sản phẩm được bảo hành theo chính sách của nhà sản xuất. Thời gian bảo hành và điều kiện cụ thể sẽ được ghi rõ trên phiếu bảo hành đi kèm sản phẩm.</p>

            <h2>9. Hủy đơn hàng</h2>
            <p>Bạn có thể hủy đơn hàng miễn phí nếu đơn hàng chưa được xử lý (trong vòng 2 giờ sau khi đặt hàng). Sau thời gian này, việc hủy đơn có thể phát sinh phí tùy theo tình trạng đơn hàng.</p>

            <h2>10. Trách nhiệm của người mua</h2>
            <p>Người mua có trách nhiệm:</p>
            <ul>
                <li>Cung cấp thông tin chính xác khi đặt hàng</li>
                <li>Thanh toán đầy đủ theo thỏa thuận</li>
                <li>Nhận hàng đúng thời gian đã hẹn</li>
                <li>Kiểm tra hàng hóa khi nhận</li>
            </ul>

            <h2>11. Liên hệ</h2>
            <p>Nếu bạn có bất kỳ câu hỏi nào về Điều khoản Bán hàng, vui lòng liên hệ:</p>
            <ul>
                <li>Email: abexyz@gmail.com</li>
                <li>Điện thoại: +84 0000 9999 88</li>
                <li>Địa chỉ: 38 Vĩnh Viễn, Phường Vườn Lài, TP.HCM</li>
            </ul>

        </div>
    </div>
</div>
@endsection
