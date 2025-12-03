// =====================================================
// FILE: public/assets/js/wishlist.js
// MỤC ĐÍCH: Xử lý Wishlist (Yêu thích) bằng LocalStorage
// =====================================================

/**
 * WISHLIST MANAGER
 * Quản lý danh sách yêu thích trong LocalStorage
 */
class WishlistManager {
    constructor() {
        this.STORAGE_KEY = 'cute_wishlist';
        this.init();
    }

    /**
     * Khởi tạo wishlist khi trang load
     */
    init() {
        this.syncUI();
        this.attachEventListeners();
    }

    /**
     * Lấy danh sách wishlist từ LocalStorage
     * @returns {Array} Mảng product IDs
     */
    getWishlist() {
        try {
            const wishlist = localStorage.getItem(this.STORAGE_KEY);
            return wishlist ? JSON.parse(wishlist) : [];
        } catch (error) {
            console.error('Error reading wishlist:', error);
            return [];
        }
    }

    /**
     * Lưu wishlist vào LocalStorage
     * @param {Array} wishlist Mảng product IDs
     */
    saveWishlist(wishlist) {
        try {
            localStorage.setItem(this.STORAGE_KEY, JSON.stringify(wishlist));
            // Không gọi this.syncUI() ở đây, chỉ gọi khi cần thiết
        } catch (error) {
            console.error('Error saving wishlist:', error);
        }
    }

    /**
     * Kiểm tra sản phẩm có trong wishlist không
     * @param {Number} productId
     * @returns {Boolean}
     */
    isInWishlist(productId) {
        const wishlist = this.getWishlist();
        return wishlist.includes(productId);
    }

    /**
     * Thêm/Xóa sản phẩm khỏi wishlist
     * @param {Number} productId
     */
    toggle(productId) {
        let wishlist = this.getWishlist();
        let added = false;
        
        const index = wishlist.indexOf(productId);

        if (index > -1) {
            // Xóa khỏi wishlist
            wishlist.splice(index, 1);
            added = false;
            var message = 'Đã xóa sản phẩm khỏi danh sách yêu thích!';
            var type = 'info';
        } else {
            // Thêm vào wishlist
            wishlist.push(productId);
            added = true;
            var message = 'Đã thêm sản phẩm vào danh sách yêu thích!';
            var type = 'success';
        }

        this.saveWishlist(wishlist);
        this.syncUI();
        
        // Hiển thị thông báo
        if (window.showToast) {
            window.showToast(message, type);
        }
        
        return added;
    }
    
    /**
     * Đồng bộ trạng thái UI (thêm/xóa class 'active')
     */
    syncUI() {
        const wishlist = this.getWishlist();
        const count = wishlist.length;

        // Cập nhật số lượng trên icon giỏ hàng/wishlist
        document.querySelectorAll('.wishlist-count').forEach(span => {
            span.textContent = count;
        });

        // Cập nhật trạng thái nút
        document.querySelectorAll('.wishlist-toggle-btn, .wishlist-btn-bottom').forEach(button => {
            const productId = parseInt(button.dataset.productId);
            if (!isNaN(productId)) {
                if (wishlist.includes(productId)) {
                    button.classList.add('active');
                } else {
                    button.classList.remove('active');
                }
            }
        });
    }

    /**
     * Gắn sự kiện click cho các nút wishlist
     */
    attachEventListeners() {
        document.querySelectorAll('.wishlist-toggle-btn, .wishlist-btn-bottom').forEach(button => {
            
            // XÓA: Loại bỏ đoạn code sau vì nó gây dư chữ "Yêu thích" trên Product Card:
            /*
            const icon = button.querySelector('i');
            if (icon && button.innerText.trim() === '') {
                button.innerHTML = `<i class="${icon.className} me-2"></i>Yêu thích`;
            }
            */

            // Thêm sự kiện click
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const productId = parseInt(button.dataset.productId);
                if (!isNaN(productId)) {
                    this.toggle(productId);
                }
            });
        });
    }
}

// =====================================================
// KHỞI TẠO
// =====================================================
let wishlistManager;

document.addEventListener('DOMContentLoaded', function() {
    console.log('🎯 Wishlist Manager initialized');
    wishlistManager = new WishlistManager();
    
    // Export ra window để dùng ở chỗ khác
    window.wishlistManager = wishlistManager;
});

// =====================================================
// HELPER FUNCTIONS (Dùng chung toàn project)
// =====================================================

/**
 * Kiểm tra sản phẩm có trong wishlist không
 * @param {Number} productId
 * @returns {Boolean}
 */
window.isInWishlist = function(productId) {
    if (window.wishlistManager) {
        return window.wishlistManager.isInWishlist(productId);
    }
    return false;
};

/**
 * Toggle wishlist
 * @param {Number} productId
 * @returns {Boolean}
 */
window.toggleWishlist = function(productId) {
    if (window.wishlistManager) {
        return window.wishlistManager.toggle(productId);
    }
    return false;
};

/**
 * Lấy số lượng wishlist
 * @returns {Number}
 */
window.getWishlistCount = function() {
    if (window.wishlistManager) {
        return window.wishlistManager.getWishlist().length;
    }
    return 0;
};