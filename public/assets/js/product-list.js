// ========================================
// PRODUCT LIST - FILTER & SORT LOGIC
// ========================================

class ProductList {
    constructor() {
        this.sortSelect = document.getElementById('sortSelect');
        this.subcategoryCheckboxes = document.querySelectorAll('.subcategory-checkbox');
        this.sizeOptions = document.querySelectorAll('.size-option');
        
        this.init();
    }

    init() {
        this.bindSortChange();
        this.bindSizeVisibility();
        this.updateSizeVisibility();
    }

    // ========== SORT HANDLING ==========
    bindSortChange() {
        if (!this.sortSelect) return;
        
        this.sortSelect.addEventListener('change', () => {
            const url = new URL(window.location.href);
            url.searchParams.set('sort', this.sortSelect.value);
            window.location.href = url.toString();
        });
    }

    // ========== SIZE VISIBILITY ==========
    bindSizeVisibility() {
        this.subcategoryCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                this.updateSizeVisibility();
            });
        });
    }

    updateSizeVisibility() {
        const sizeMapping = window.PRODUCT_SIZE_MAPPING || {};
        
        const selectedSubcategories = Array.from(this.subcategoryCheckboxes)
            .filter(cb => cb.checked)
            .map(cb => cb.dataset.subcategory);
        
        // Nếu không chọn subcategory nào, hiện tất cả sizes
        if (selectedSubcategories.length === 0) {
            this.sizeOptions.forEach(opt => {
                opt.style.display = 'flex';
            });
            return;
        }
        
        // Lấy các size types cần hiển thị
        const requiredSizeTypes = new Set();
        selectedSubcategories.forEach(subcat => {
            const sizeType = sizeMapping[subcat];
            if (sizeType) {
                requiredSizeTypes.add(sizeType);
            }
        });
        
        // Hiện/ẩn size options
        this.sizeOptions.forEach(opt => {
            const sizeType = opt.dataset.sizeType;
            opt.style.display = requiredSizeTypes.has(sizeType) ? 'flex' : 'none';
        });
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    new ProductList();
});