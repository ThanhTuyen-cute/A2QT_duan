<footer class="main-footer">
    <div class="footer-container">
        
        <div class="footer-column contact-info">
            <div class="footer-logo">
                <a href="{{ url('/') }}">
                    {{-- SUPABASE_PRODUCT_BASE_URL đã bao gồm dấu "/" ở cuối, nên không cần thêm nữa --}}
                    <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}logo.png" alt="logo">
                </a>
            </div>
            <p>
                <strong>Phone</strong> &nbsp;: +84 0000 9999 88<br>
                <strong>Email</strong> &nbsp;&nbsp;: abexyz@gmail.com<br>
                <strong>Address</strong> : 38 Vĩnh Viễn<br>
                 Phường Vườn Lài, TP.HCM
            </p>
        </div>

        <div class="footer-column">
            <div class="column-title">Chăm sóc khách hàng</div>
            <ul class="footer-links">
                <li><a href="#">Chúng tôi có thể giúp gì cho bạn?</a></li>
                <li><a href="{{ route('contact.show') }}">Liên hệ với chúng tôi</a></li>
                <li><a href="{{ route('orders.index') }}">Theo dõi đơn hàng</a></li>
                <li><a href="#">Câu hỏi thường gặp</a></li>
            </ul>
        </div>

        <div class="footer-column">
            <div class="column-title">Khu vực pháp lý</div>
            <ul class="footer-links">
                <li><a href="{{ route('policy.terms-of-use') }}">Điều khoản và điều kiện sử dụng</a></li>
                <li><a href="{{ route('policy.terms-of-sale') }}">Điều khoản và điều kiện bán hàng</a></li>
                <li><a href="{{ route('policy.privacy') }}">Chính sách bảo mật</a></li>
            </ul>
        </div>

        <div class="footer-column last-column">
            <div class="column-title">Theo dõi chúng tôi</div>
                <a href="https://www.facebook.com/"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.tiktok.com/explore"><i class="fa-brands fa-tiktok"></i></a>
                <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                <a href="https://www.youtube.com/"><i class="fa-brands fa-youtube"></i></a>
        </div>
    </div>
</footer>