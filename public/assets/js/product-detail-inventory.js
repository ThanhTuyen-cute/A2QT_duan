document.addEventListener('DOMContentLoaded', function() {
    
    const colorCircles = document.querySelectorAll('.color-circle');
    const sizeBoxes = document.querySelectorAll('.size-box');
    const quantityInput = document.getElementById('quantity');
    const decreaseBtn = document.getElementById('decreaseQty');
    const increaseBtn = document.getElementById('increaseQty'); 
    const addToCartBtn = document.getElementById('addToCartBtn');
    const colorInput = document.getElementById('selectedColor');
    const sizeInput = document.getElementById('selectedSize');
    const stockDisplay = document.getElementById('stockDisplay');
    const stockCount = document.getElementById('stockCount');
    
    let selectedColor = '';
    let selectedSize = '';
    let currentStock = 999;

    // ========== HÀM HELPER ==========
    
    // Hàm này đọc dữ liệu kho (được truyền từ file detail.blade.php)
    function getStock(color, size) {
        if (!TRACK_INVENTORY) return 999;
        const key = `${color}-${size}`;
        return INVENTORY_DATA[key] || 0;
    }

    function updateAddButton() {
        const canAdd = selectedColor && selectedSize && currentStock > 0;
        addToCartBtn.disabled = !canAdd;
    }

    // Hàm này cập nhật giao diện (hiển thị "HẾT HÀNG" hoặc số lượng)
    function updateStockDisplay() {
        if (!TRACK_INVENTORY || !stockDisplay || !stockCount) {
            if (stockDisplay) stockDisplay.style.display = 'none';
            return;
        }

        if (selectedColor && selectedSize) {
            stockDisplay.style.display = 'block';
            stockCount.classList.remove('text-primary', 'text-danger', 'stock-available', 'stock-unavailable');

            if (currentStock > 0) {
                stockCount.textContent = `${currentStock}`;  // Hiển thị: Còn 5
                stockCount.classList.add('stock-available'); 
            } else {
                stockCount.textContent = 'HẾT HÀNG';        // Hiển thị: HẾT HÀNG
                stockCount.classList.add('stock-unavailable'); 
            }
        } else {
            stockDisplay.style.display = 'none';
        }
        
        updateAddButton(); // Tắt nút "Thêm vào giỏ" nếu hết hàng
    }

    // ========== CHỌN MÀU ==========
    
    // Khi người dùng chọn MÀU
    colorCircles.forEach(circle => {
        circle.addEventListener('click', function() {
            colorCircles.forEach(c => c.classList.remove('selected'));
            this.classList.add('selected');
            
            selectedColor = this.dataset.color;
            colorInput.value = selectedColor;
            selectedSize = '';
            sizeInput.value = '';
            
            // Cập nhật sizes
            const product_sizes = window.ALL_SIZES || [];
            // Lặp qua tất cả các SIZE
            sizeBoxes.forEach(box => {
                box.classList.remove('selected', 'out-of-stock');
                const size = box.dataset.size;

                // KIỂM TRA KHO CỦA SIZE TƯƠNG ỨNG VỚI MÀU
                const stock = getStock(selectedColor, size);
                
                // Nếu hết hàng (stock=0), làm mờ size đó đi
                if (TRACK_INVENTORY && stock === 0) {
                    box.classList.add('out-of-stock');
                }
            });
            
            currentStock = 0;
            updateStockDisplay();
        });
    });

    // ========== CHỌN SIZE ==========
    
    sizeBoxes.forEach(box => {
        box.addEventListener('click', function() {
            if (this.classList.contains('out-of-stock')) return;

            sizeBoxes.forEach(b => b.classList.remove('selected'));
            this.classList.add('selected');

            selectedSize = this.dataset.size;
            sizeInput.value = selectedSize;
            currentStock = getStock(selectedColor, selectedSize);
            
            updateStockDisplay();
        });
    });

    // ========== QUANTITY ==========
    
    decreaseBtn.addEventListener('click', () => {
        let val = parseInt(quantityInput.value);
        if (val > 1) quantityInput.value = val - 1;
    });

    increaseBtn.addEventListener('click', () => {
        let val = parseInt(quantityInput.value);
        let maxQty = TRACK_INVENTORY ? Math.min(currentStock, 99) : 99;
        
        if (val < maxQty) {
            quantityInput.value = val + 1;
        } else if (TRACK_INVENTORY && val >= currentStock) {
            window.showToast(`Chỉ còn ${currentStock} sản phẩm`, 'warning');
        }
    });

    // ========== THÊM GIỎ HÀNG ==========
    
    addToCartBtn.addEventListener('click', function(e) {
        e.preventDefault();
        
        if (this.disabled) return;
        
        if (!selectedColor || !selectedSize) {
            window.showToast('Vui lòng chọn đầy đủ Màu và Size', 'error');
            return;
        }

        if (currentStock <= 0) {
            window.showToast('Sản phẩm đã hết hàng', 'error');
            return;
        }
        
        const quantity = parseInt(quantityInput.value);
        
        this.disabled = true;
        const originalHTML = this.innerHTML;
        this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang thêm...';

        fetch(ADD_TO_CART_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': window.getCsrfToken()
            },
            body: JSON.stringify({
                product_id: PRODUCT_ID,
                color: selectedColor,
                size: selectedSize,
                quantity: quantity
            })
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(errorData => {
                    if (response.status === 401 && errorData.redirect) {
                        window.showToast(errorData.message, 'error');
                        setTimeout(() => window.location.href = errorData.redirect, 1500);
                    } else {
                        window.showToast(errorData.message || 'Có lỗi xảy ra', 'error');
                    }
                    throw new Error(errorData.message);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                window.showToast('Đã thêm sản phẩm vào giỏ hàng!', 'success');
                
                if (typeof window.updateCartCount === 'function') {
                    window.updateCartCount();
                }
                
                // Reset
                setTimeout(() => {
                    colorCircles.forEach(c => c.classList.remove('selected'));
                    sizeBoxes.forEach(s => s.classList.remove('selected'));
                    selectedColor = '';
                    selectedSize = '';
                    colorInput.value = '';
                    sizeInput.value = '';
                    quantityInput.value = 1;
                    currentStock = 999;
                    updateStockDisplay();
                }, 1000);
            } else {
                window.showToast(data.message || 'Có lỗi xảy ra', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
        })
        .finally(() => {
            this.disabled = false;
            this.innerHTML = originalHTML;
            updateAddButton();
        });
    });

    // ========== KHỞI TẠO ==========
    
    if (colorCircles.length === 1) {
        colorCircles[0].click();
    }
    
    updateAddButton();
});