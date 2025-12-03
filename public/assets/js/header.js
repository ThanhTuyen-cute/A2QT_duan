document.addEventListener('DOMContentLoaded', function() {
    // Code chạy sau khi HTML đã load xong

    // 1. Khai báo các biến DOM cần thiết

    // Lấy tất cả các mục menu chính có thuộc tính data-target (Nam, Nữ, Phụ kiện)
    const navItems = document.querySelectorAll('.nav-item[data-target]'); //Ví dụ: Mục "Nữ" có data-target="content-nu"

    // Container bao bọc toàn bộ nội dung Mega Menu (nội dung dropdown xuất hiện khi click)
    const megaContainer = document.querySelector('.mega-dropdown-container');

    // Lấy tất cả các khối nội dung bên trong Mega Menu (VD: nội dung của "Nữ") _có 3 khối danh mục: Nam, Nữ, Phụ kiện
    const contentItems = document.querySelectorAll('.mega-content-item');  //VD: content-nam, content-nu, content-phu-kien

    // Nút đóng (X)
    const closeButton = document.querySelector('.mega-close-btn');

    // // 2. Hàm ẩn tất cả Mega Menu
    function hideAllMenus() {
        megaContainer.classList.remove('active');  // Xóa active khỏi container --> Ẩn mega menu
        contentItems.forEach(content => content.classList.remove('active'));  // Xóa active khỏi tất cả nội dung → Reset trạng thái
        navItems.forEach(item => item.classList.remove('active'));           // ... khỏi các link → Không còn link nào được đánh dấu
    }


    // 3. Xử lý sự kiện CLICK vào các link chính trên Header
    navItems.forEach(item => {
        // Lắng nghe click vào link bên trong (nav-link)
        item.querySelector('.nav-link').addEventListener('click', function(e) {

            // Ngăn chặn link chuyển trang
            e.preventDefault(); 
            
            // Lấy ID của nội dung mục tiêu (ví dụ: 'mega-menu-nu')
            const targetId = item.getAttribute('data-target');
            const targetContent = document.getElementById(targetId);
            //Ví dụ: Click "Nữ" → lấy data-target="content-nu" → tìm <div id="content-nu">

            if (!targetContent) return; 

            // Nếu menu đang mở và click lại vào cùng mục đó -> Tắt menu
            if (item.classList.contains('active')) {
                hideAllMenus();
                return;
            }
            
            // 1. Tắt tất cả active state của links và contents
            navItems.forEach(nav => nav.classList.remove('active'));
            contentItems.forEach(content => content.classList.remove('active'));

            // 2. Kích hoạt link hiện tại và container
            item.classList.add('active');
            megaContainer.classList.add('active');

            // 3. Hiển thị nội dung mục tiêu
            targetContent.classList.add('active');
        });
    });

    // Xử lý nút Đóng X (Nút này đóng toàn bộ container)
    if (closeButton) {
        closeButton.addEventListener('click', function(e) {
            e.stopPropagation(); // Ngăn sự kiện lan truyền lên phần tử cha
            hideAllMenus();      // Đóng toàn bộ menu
        });
    }
    
    // Xử lý click ra ngoài để đóng menu
    document.addEventListener('click', function(e) {
        // Kiểm tra xem click có nằm ngoài Header và Mega Container hay không
        const isClickInsideHeader = e.target.closest('.main-nav');
        const isClickInsideMegaMenu = e.target.closest('.mega-dropdown-container');

        if (!isClickInsideHeader && !isClickInsideMegaMenu) {
            hideAllMenus();
        }
    });
});