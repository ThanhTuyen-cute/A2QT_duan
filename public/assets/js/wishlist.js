// =====================================================
// FILE: public/assets/js/wishlist.js
// MỤC ĐÍCH: Xử lý Wishlist (Yêu thích) với Database
// =====================================================

class WishlistManager {
    constructor() {
        this.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
        this.wishlistIds = new Set(); // Cache IDs trong memory
        this.init();
    }

    async init() {
        await this.loadWishlistIds();
        this.syncUI();
        this.attachEventListeners();
    }

    /**
     * Load danh sách product IDs từ server
     */
    async loadWishlistIds() {
        try {
            const response = await fetch('/api/wishlist/ids');
            const ids = await response.json();
            this.wishlistIds = new Set(ids);
        } catch (error) {
            console.error('Error loading wishlist:', error);
        }
    }

    /**
     * Toggle wishlist
     */
    async toggle(productId) {
        try {
            const response = await fetch('/wishlist/toggle', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.csrfToken
                },
                body: JSON.stringify({ product_id: productId })
            });

            const data = await response.json();

            if (data.success) {
                // Update cache
                if (data.action === 'added') {
                    this.wishlistIds.add(productId);
                } else {
                    this.wishlistIds.delete(productId);
                }

                // Update UI
                this.syncUI();

                // Show toast
                if (window.showToast) {
                    window.showToast(data.message, data.action === 'added' ? 'success' : 'info');
                }

                return data.action === 'added';
            }
        } catch (error) {
            console.error('Error toggling wishlist:', error);
            if (window.showToast) {
                window.showToast('Có lỗi xảy ra. Vui lòng thử lại!', 'error');
            }
        }
    }

    /**
     * Kiểm tra sản phẩm có trong wishlist không
     */
    isInWishlist(productId) {
        return this.wishlistIds.has(parseInt(productId));
    }

    /**
     * Đồng bộ UI (thêm/xóa class 'active')
     */
    syncUI() {
        document.querySelectorAll('[data-product-id]').forEach(button => {
            const productId = parseInt(button.dataset.productId);
            
            if (this.isInWishlist(productId)) {
                button.classList.add('active');
                const icon = button.querySelector('i');
                if (icon) {
                    icon.classList.remove('bi-heart');
                    icon.classList.add('bi-heart-fill');
                }
            } else {
                button.classList.remove('active');
                const icon = button.querySelector('i');
                if (icon) {
                    icon.classList.remove('bi-heart-fill');
                    icon.classList.add('bi-heart');
                }
            }
        });
    }

    /**
     * Gắn sự kiện click
     */
    attachEventListeners() {
        document.addEventListener('click', async (e) => {
            const button = e.target.closest('.wishlist-btn-overlay, .wishlist-toggle-btn, .btn-wishlist');
            
            if (button) {
                e.preventDefault();
                const productId = parseInt(button.dataset.productId);
                
                if (!isNaN(productId)) {
                    await this.toggle(productId);
                }
            }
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
    window.wishlistManager = wishlistManager;
});