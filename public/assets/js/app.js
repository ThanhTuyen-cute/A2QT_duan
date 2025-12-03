// =====================================================
// FILE: public/assets/js/app.js (FIXED - Real-time update)
// =====================================================

/**
 * Hiển thị Toast thông báo
 * @param {string} message - Nội dung thông báo
 * @param {string} type - Loại thông báo ('success', 'error', 'warning')
 */
window.showToast = function(message, type = 'success') {
    const toast = document.getElementById('successToast');
    const toastMessage = document.getElementById('toastMessage');
    const toastIcon = toast?.querySelector('i'); // ✅ Thêm optional chaining

    if (!toast || !toastMessage) return;

    // Reset classes
    toast.className = 'toast-notification';
    if (toastIcon) toastIcon.className = 'me-2'; // ✅ Thêm check

    // Set content and type
    toastMessage.textContent = message;
    
    switch (type) {
        case 'success':
            toast.classList.add('success');
            if (toastIcon) toastIcon.classList.add('bi', 'bi-check-circle-fill');
            break;
        case 'error':
            toast.classList.add('error');
            if (toastIcon) toastIcon.classList.add('bi', 'bi-x-octagon-fill');
            break;
        case 'warning':
            toast.classList.add('warning');
            if (toastIcon) toastIcon.classList.add('bi', 'bi-exclamation-triangle-fill');
            break;
        default:
            toast.classList.add('success');
            if (toastIcon) toastIcon.classList.add('bi', 'bi-check-circle-fill');
            break;
    }

    // Show toast
    toast.classList.add('show');

    // Hide after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
    }, 3000);
}

/**
 * ✅ Cập nhật số lượng giỏ hàng trên header (REAL-TIME)
 */
window.updateCartCount = function() {
    console.log('🔄 Đang cập nhật cart count...'); // Debug
    
    fetch('/cart/count')
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            console.log('✅ Cart count từ server:', data.count); // Debug
            
            // ✅ SỬA ĐỔI: THÊM SELECTOR ID CHÍNH XÁC '#cart-badge' TỪ HEADER
            const selectors = [
                '#cart-badge',           // <--- THÊM DÒNG NÀY (ID CHÍNH XÁC)
                '#cart-count',           // ID thường dùng
                '.cart-count',           // Class
                '[data-cart-count]',     // Data attribute
            ];
            
            let updated = false;
            
            selectors.forEach(selector => {
                const elements = document.querySelectorAll(selector);
                if (elements.length > 0) {
                    console.log(`✅ Tìm thấy element: ${selector}`, elements); // Debug
                    
                    elements.forEach(el => {
                        el.textContent = data.count;
                        
                        // Cập nhật display style
                        el.style.display = data.count > 0 ? 'inline' : 'none';

                        // Hiệu ứng highlight
                        el.style.transition = 'all 0.3s ease';
                        el.style.transform = 'scale(1.3)';
                        el.style.backgroundColor = '#28a745'; // Màu xanh lá cây tạm thời
                        el.style.color = 'white';
                        
                        setTimeout(() => {
                            el.style.transform = 'scale(1)';
                            // Reset màu nền về mặc định của badge ('bg-danger')
                            // Nếu bạn muốn reset, hãy dùng dòng này:
                            // el.style.backgroundColor = ''; 
                        }, 300);
                        
                        updated = true;
                    });
                }
            });
            
            if (!updated) {
                console.warn('⚠️ KHÔNG tìm thấy element cart count. Selectors đã thử:', selectors);
                console.log('💡 Kiểm tra HTML header để tìm đúng selector');
            }
        })
        .catch(error => {
            console.error('❌ Error updating cart count:', error);
        });
};

/**
 * Format giá VND
 */
window.formatPrice = function(price) {
    return new Intl.NumberFormat('vi-VN').format(price) + ' VNĐ';
};

/**
 * Lấy CSRF Token
 */
window.getCsrfToken = function() {
    return document.querySelector('meta[name="csrf-token"]')?.content;
};

// =====================================
// KHỞI TẠO CHUNG
// =====================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('📱 App.js loaded'); // Debug
    
    // Luôn cập nhật số lượng giỏ hàng khi trang load
    updateCartCount();
    
    // Auto dismiss alerts sau 5 giây
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

});