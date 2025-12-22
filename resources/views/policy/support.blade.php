@extends('app') 
{{-- Thay 'layouts.app' bằng tên layout chính của bạn --}}

@section('title', 'Điều khoản và Điều kiện')
{{-- Đặt CSS vào đây hoặc liên kết file CSS riêng --}}
@section('styles')
<style>
    /* CSS CƠ BẢN cho bố cục 2 cột và menu bên trái */
    .policy-container {
        display: flex;
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 15px;
    }
    .policy-sidebar {
        width: 250px; /* Chiều rộng cố định cho menu */
        flex-shrink: 0;
        padding-right: 40px;
    }
    .policy-content {
        flex-grow: 1;
        padding-left: 20px;
        border-left: 1px solid #eee; /* Đường kẻ dọc nhẹ ngăn cách */
    }
    .policy-sidebar a {
        display: block;
        padding: 10px 0;
        color: #555;
        text-decoration: none;
        font-weight: 500;
        transition: color 0.2s;
    }
    .policy-sidebar a:hover {
        color: #000;
    }
    /* Style cho mục đang được chọn (tương tự như hình) */
    .policy-sidebar a.active {
        color: #000;
        font-weight: 700;
        /* Thêm gạch chân hoặc border nếu cần */
    }
    .policy-content h1 {
        font-size: 28px;
        margin-bottom: 5px;
    }
    .policy-content h2 {
        font-size: 22px;
        margin-top: 30px;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')

<div class="policy-container">
    
    {{-- PHẦN MENU ĐIỀU HƯỚNG BÊN TRÁI --}}
    <div class="policy-sidebar">
        
        {{-- Menu chính sách. Điều hướng bằng cách trỏ đến anchor link (#) trên chính trang này --}}
        <a href="#dieu-khoan" class="active">Điều khoản và điều kiện</a> 
        <a href="#bao-mat">Chính sách bảo mật</a>
        <a href="#doi-tra">Chính sách đổi trả</a>
        <a href="#bao-hanh">Chính sách bảo hành</a>
        <a href="#khach-hang">Chính sách khách hàng thân thiết</a>
        <a href="{{ route('contact.show') }}">Liên hệ</a> 
        <a href="#">Trung tâm hỗ trợ</a>
    </div>

    {{-- PHẦN NỘI DUNG CHÍNH (ĐIỀU KHOẢN VÀ ĐIỀU KIỆN) --}}
    <div class="policy-content">
        
        {{-- HEADER TRANG (BREADCRUMB) --}}
        <div class="policy-breadcrumb" style="margin-bottom: 20px;">
            <a href="{{ route('home') }}">Trang chủ</a> > Điều khoản và điều kiện
        </div>
        
        {{-- Nội dung chính sách (phần này sẽ hiển thị khi link #dieu-khoan được gọi) --}}
        <h1 id="dieu-khoan">Điều khoản và Điều kiện Sử dụng</h1> 
        <p style="color: #777;">Cập nhật lần cuối: Tháng 11 26, 2025</p>

        <h2>1. Quyền sử dụng và truy cập website</h2>
        <p>Chào mừng bạn đến với website **[Tên website của bạn]**. Bằng cách sử dụng website, bạn vui lòng **chấp nhận** và **đồng ý** tuân theo tất cả các quy định được nêu trong văn bản này. Các điều khoản có thể được điều chỉnh, cập nhật bởi **[Tên công ty/website của bạn]** tùy từng thời điểm mà không thông báo trước, vì vậy hãy kiểm tra thường xuyên để biết những thay đổi mới đối với Điều khoản Sử dụng.</p>
        
        <p>Website chỉ dành cho mục đích sử dụng thông tin cá nhân của Quý khách trong việc giao dịch mua và bán, bao gồm xem, cung cấp thông tin cho website, tải xuống thông tin sản phẩm. **[Tên website của bạn]** có thể chấm dứt Điều khoản Sử dụng và từ chối bạn truy cập vào website bất cứ lúc nào và không cần thông báo nếu Khách hàng không tuân thủ hoặc vi phạm các điều khoản trong Điều khoản Sử dụng này.</p>
        
        <h2>2. Sản phẩm và Dịch vụ của [Tên Website của bạn]</h2>
        <p>**[Tên website của bạn]** nỗ lực để cung cấp các thông tin mô tả sản phẩm là chính xác nhất có thể. Tuy nhiên, chúng tôi không đảm bảo rằng tất cả cả mô tả sản phẩm hoặc nội dung khác trên Website là hoàn toàn chính xác, đôi lúc chúng tôi vẫn có thể xảy ra những sai sót nhỏ.</p>
        
        <p>Đặc biệt, về "Hướng dẫn chọn size sản phẩm" cũng như các mô tả khác trên website chỉ mang tính chất tham khảo. Bạn xác nhận rằng các thông tin trên chỉ mang tính chất tham khảo và có thể có sự khác biệt nhỏ do cài đặt hiển thị của thiết bị hoặc các yếu tố khách quan khác.</p>
        
        <h2>3. Chính sách Bảo mật và Thông tin Khách hàng</h2>
        <p>Việc thu thập và sử dụng thông tin cá nhân của Khách hàng được thực hiện tuân thủ theo **Chính sách Bảo mật** của **[Tên website của bạn]**. Khi cung cấp thông tin cho chúng tôi, bạn cam kết rằng thông tin đó là **chính xác, đầy đủ và hợp pháp**. Bạn có trách nhiệm tự bảo vệ mật khẩu và tài khoản của mình.</p>
        
        <h2>4. Hành vi bị cấm</h2>
        <p>Bạn đồng ý không sử dụng website **[Tên website của bạn]** để thực hiện bất kỳ hành vi nào sau đây:</p>
        <ul>
            <li>Đăng tải, truyền tải hoặc phổ biến bất kỳ nội dung nào là bất hợp pháp, gây hại, đe dọa, lạm dụng, quấy rối, phỉ báng, thô tục, khiêu dâm, hoặc xâm phạm quyền riêng tư của người khác.</li>
            <li>Xâm nhập hoặc cố gắng xâm nhập vào hệ thống của website hoặc gây ảnh hưởng đến hiệu suất hoạt động.</li>
            <li>Sử dụng bất kỳ thiết bị, phần mềm hoặc thủ thuật nào để can thiệp vào hoạt động bình thường của Website.</li>
        </ul>
        
        {{-- CÁC PHẦN CHÍNH SÁCH KHÁC SẼ ĐƯỢC ĐẶT TIẾP XUỐNG DƯỚI VỚI ID TƯƠNG ỨNG --}}
        
        <h1 id="bao-mat" style="margin-top: 50px;">Chính Sách Bảo Mật</h1>
        <p>Nội dung Chính sách Bảo mật sẽ được đặt ở đây...</p>
        
        <h1 id="doi-tra" style="margin-top: 50px;">Chính Sách Đổi Trả</h1>
        <p>Nội dung Chính sách Đổi trả sẽ được đặt ở đây...</p>
        
        <h1 id="bao-hanh" style="margin-top: 50px;">Chính Sách Bảo Hành</h1>
        <p>Nội dung Chính sách Bảo hành sẽ được đặt ở đây...</p>
        
        <h1 id="khach-hang" style="margin-top: 50px;">Chính Sách Khách Hàng Thân Thiết</h1>
        <p>Nội dung Chính sách Khách hàng thân thiết sẽ được đặt ở đây...</p>

    </div>
</div>

@endsection