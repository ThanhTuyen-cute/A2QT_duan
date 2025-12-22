// =====================================================
// FILE: public/assets/js/theme-switcher.js
// MỤC ĐÍCH: Xử lý chuyển đổi theme với Modal
// =====================================================

class ThemeSwitcher {
    constructor() {
        this.STORAGE_KEY = 'user_theme';
        this.currentTheme = this.getSavedTheme();
        this.init();
    }

    /**
     * Khởi tạo
     */
    init() {
        this.applyTheme(this.currentTheme);
        this.attachEventListeners();
        this.updateActiveState();
    }

    /**
     * Lấy theme đã lưu từ localStorage
     */
    getSavedTheme() {
        return localStorage.getItem(this.STORAGE_KEY) || 'default';
    }

    /**
     * Lưu theme vào localStorage
     */
    saveTheme(theme) {
        localStorage.setItem(this.STORAGE_KEY, theme);
    }

    /**
     * Áp dụng theme
     */
    applyTheme(theme) {
        // Đổi logic kiểm tra 'blue' thành 'red'
        if (theme === 'red') {
            document.documentElement.setAttribute('data-theme', 'red');
        } else {
            document.documentElement.removeAttribute('data-theme');
        }
        this.currentTheme = theme;
        this.saveTheme(theme);
    }

    /**
     * Update trạng thái active cho button
     */
    updateActiveState() {
        document.querySelectorAll('.theme-option-card').forEach(btn => {
            const btnTheme = btn.dataset.theme;
            if (btnTheme === this.currentTheme) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
    }

    /**
     * Gắn sự kiện click
     */
    attachEventListeners() {
        document.querySelectorAll('.theme-option-card').forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const theme = button.dataset.theme;
                this.applyTheme(theme);
                this.updateActiveState();
                
                // Show toast notification
                if (window.showToast) {
                    // Đổi tên hiển thị từ Xanh dương -> Đỏ
                    const themeName = theme === 'red' ? 'Đỏ' : 'Mặc định';
                    window.showToast(`Đã chuyển sang chủ đề ${themeName}`, 'success');
                }
                
                // Đóng modal sau 0.5s
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('themeModal'));
                    if (modal) modal.hide();
                }, 500);
            });
        });
    }
}

// =====================================================
// KHỞI TẠO
// =====================================================
document.addEventListener('DOMContentLoaded', function() {
    console.log('🎨 Theme Switcher initialized');
    const themeSwitcher = new ThemeSwitcher();
    window.themeSwitcher = themeSwitcher;
});