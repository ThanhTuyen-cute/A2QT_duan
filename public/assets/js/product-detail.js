// ========================================
// PRODUCT DETAIL - MAIN LOGIC
// ========================================

class ProductDetail {
    constructor() {
        this.elements = {
            colorCircles: document.querySelectorAll('.color-circle'),
            sizeBoxes: document.querySelectorAll('.size-box'),
            quantityInput: document.getElementById('quantity'),
            decreaseBtn: document.getElementById('decreaseQty'),
            increaseBtn: document.getElementById('increaseQty'),
            addToCartBtn: document.getElementById('addToCartBtn'),
            colorInput: document.getElementById('selectedColor'),
            sizeInput: document.getElementById('selectedSize'),
            stockDisplay: document.getElementById('stockDisplay'),
            stockCount: document.getElementById('stockCount')
        };

        this.state = {
            selectedColor: '',
            selectedSize: '',
            currentStock: 999,
            quantity: 1
        };

        this.init();
    }

    init() {
        this.bindEvents();
        this.autoSelectFirstColor();
    }

    bindEvents() {
        // Color selection
        this.elements.colorCircles.forEach(circle => {
            circle.addEventListener('click', (e) => this.handleColorSelect(e));
        });

        // Size selection
        this.elements.sizeBoxes.forEach(box => {
            box.addEventListener('click', (e) => this.handleSizeSelect(e));
        });

        // Quantity controls
        this.elements.decreaseBtn?.addEventListener('click', () => this.decreaseQuantity());
        this.elements.increaseBtn?.addEventListener('click', () => this.increaseQuantity());

        // Add to cart
        this.elements.addToCartBtn?.addEventListener('click', (e) => this.addToCart(e));
    }

    // ========== COLOR SELECTION ==========
    handleColorSelect(e) {
        const circle = e.currentTarget;
        
        // Remove selection from all
        this.elements.colorCircles.forEach(c => c.classList.remove('selected'));
        
        // Select current
        circle.classList.add('selected');
        
        // Update state
        this.state.selectedColor = circle.dataset.color;
        this.elements.colorInput.value = this.state.selectedColor;
        
        // Reset size
        this.state.selectedSize = '';
        this.elements.sizeInput.value = '';
        this.elements.sizeBoxes.forEach(b => b.classList.remove('selected'));
        
        // Update size availability
        this.updateSizeAvailability();
        
        // Update stock display
        this.state.currentStock = 0;
        this.updateStockDisplay();
    }

    // ========== SIZE SELECTION ==========
    handleSizeSelect(e) {
        const box = e.currentTarget;
        
        if (box.classList.contains('out-of-stock')) return;
        
        // Remove selection from all
        this.elements.sizeBoxes.forEach(b => b.classList.remove('selected'));
        
        // Select current
        box.classList.add('selected');
        
        // Update state
        this.state.selectedSize = box.dataset.size;
        this.elements.sizeInput.value = this.state.selectedSize;
        
        // Get stock for this combination
        this.state.currentStock = this.getStock(this.state.selectedColor, this.state.selectedSize);
        
        // Update display
        this.updateStockDisplay();
    }

    // ========== SIZE AVAILABILITY ==========
    updateSizeAvailability() {
        this.elements.sizeBoxes.forEach(box => {
            box.classList.remove('out-of-stock');
            
            const size = box.dataset.size;
            const stock = this.getStock(this.state.selectedColor, size);
            
            if (TRACK_INVENTORY && stock === 0) {
                box.classList.add('out-of-stock');
            }
        });
    }

    // ========== QUANTITY CONTROLS ==========
    decreaseQuantity() {
        if (this.state.quantity > 1) {
            this.state.quantity--;
            this.elements.quantityInput.value = this.state.quantity;
        }
    }

    increaseQuantity() {
        const maxQty = TRACK_INVENTORY ? Math.min(this.state.currentStock, 99) : 99;
        
        if (this.state.quantity < maxQty) {
            this.state.quantity++;
            this.elements.quantityInput.value = this.state.quantity;
        } else if (TRACK_INVENTORY && this.state.quantity >= this.state.currentStock) {
            window.showToast(`Chỉ còn ${this.state.currentStock} sản phẩm`, 'warning');
        }
    }

    // ========== STOCK HELPERS ==========
    getStock(color, size) {
        if (!TRACK_INVENTORY) return 999;
        const key = `${color}-${size}`;
        return INVENTORY_DATA[key] || 0;
    }

    updateStockDisplay() {
        if (!TRACK_INVENTORY || !this.elements.stockDisplay) {
            if (this.elements.stockDisplay) {
                this.elements.stockDisplay.style.display = 'none';
            }
            this.updateAddButton();
            return;
        }

        if (this.state.selectedColor && this.state.selectedSize) {
            this.elements.stockDisplay.style.display = 'block';
            this.elements.stockCount.classList.remove('stock-available', 'stock-unavailable');

            if (this.state.currentStock > 0) {
                this.elements.stockCount.textContent = `${this.state.currentStock}`;
                this.elements.stockCount.classList.add('stock-available');
            } else {
                this.elements.stockCount.textContent = 'HẾT HÀNG';
                this.elements.stockCount.classList.add('stock-unavailable');
            }
        } else {
            this.elements.stockDisplay.style.display = 'none';
        }
        
        this.updateAddButton();
    }

    updateAddButton() {
        const canAdd = this.state.selectedColor && 
                      this.state.selectedSize && 
                      this.state.currentStock > 0;
        
        this.elements.addToCartBtn.disabled = !canAdd;
    }

    // ========== ADD TO CART ==========
    async addToCart(e) {
        e.preventDefault();
        
        if (this.elements.addToCartBtn.disabled) return;
        
        // Validate
        if (!this.state.selectedColor || !this.state.selectedSize) {
            window.showToast('Vui lòng chọn đầy đủ Màu và Size', 'error');
            return;
        }

        if (this.state.currentStock <= 0) {
            window.showToast('Sản phẩm đã hết hàng', 'error');
            return;
        }
        
        // Disable button
        this.elements.addToCartBtn.disabled = true;
        const originalHTML = this.elements.addToCartBtn.innerHTML;
        this.elements.addToCartBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang thêm...';

        try {
            const response = await fetch(ADD_TO_CART_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.getCsrfToken()
                },
                body: JSON.stringify({
                    product_id: PRODUCT_ID,
                    color: this.state.selectedColor,
                    size: this.state.selectedSize,
                    quantity: this.state.quantity
                })
            });

            if (!response.ok) {
                const errorData = await response.json();
                
                if (response.status === 401 && errorData.redirect) {
                    window.showToast(errorData.message, 'error');
                    setTimeout(() => window.location.href = errorData.redirect, 1500);
                } else {
                    window.showToast(errorData.message || 'Có lỗi xảy ra', 'error');
                }
                return;
            }

            const data = await response.json();
            
            if (data.success) {
                window.showToast('Đã thêm sản phẩm vào giỏ hàng!', 'success');
                
                // Update cart count
                if (typeof window.updateCartCount === 'function') {
                    window.updateCartCount();
                }
                
                // Reset after 1s
                setTimeout(() => this.resetSelection(), 1000);
            } else {
                window.showToast(data.message || 'Có lỗi xảy ra', 'error');
            }
            
        } catch (error) {
            console.error('Error:', error);
            window.showToast('Có lỗi xảy ra, vui lòng thử lại', 'error');
        } finally {
            this.elements.addToCartBtn.disabled = false;
            this.elements.addToCartBtn.innerHTML = originalHTML;
            this.updateAddButton();
        }
    }

    // ========== RESET ==========
    resetSelection() {
        this.elements.colorCircles.forEach(c => c.classList.remove('selected'));
        this.elements.sizeBoxes.forEach(s => s.classList.remove('selected'));
        
        this.state.selectedColor = '';
        this.state.selectedSize = '';
        this.state.currentStock = 999;
        this.state.quantity = 1;
        
        this.elements.colorInput.value = '';
        this.elements.sizeInput.value = '';
        this.elements.quantityInput.value = 1;
        
        this.updateStockDisplay();
    }

    // ========== AUTO SELECT ==========
    autoSelectFirstColor() {
        if (this.elements.colorCircles.length === 1) {
            this.elements.colorCircles[0].click();
        }
    }
}

// Initialize when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new ProductDetail();
});