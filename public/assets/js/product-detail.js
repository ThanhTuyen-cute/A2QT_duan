// ========================================
// PRODUCT DETAIL - INLINE CODE ĐÃ CHUYỂN SANG FILE
// ========================================

// Đợi DOM load xong
document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // 1. THAY ĐỔI HÌNH CHÍNH KHI CLICK THUMB
    // ==========================================
    window.changeMainImage = function(src, thumbnailElement) {
        const mainImg = document.querySelector('.product-detail-image');
        if (mainImg) mainImg.src = src;

        document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('border-primary'));
        if (thumbnailElement) thumbnailElement.classList.add('border-primary');
    };

    // ==========================================
    // 2. XỬ LÝ KHI CHỌN MÀU
    // ==========================================
    function onColorSelect(colorName) {
        document.getElementById('selectedColor').value = colorName;

        // A. Đổi hình ảnh theo màu
        if (window.productImagesByColor && 
            window.productImagesByColor[colorName] && 
            window.productImagesByColor[colorName].length > 0) {
            
            const newImages = window.productImagesByColor[colorName];
            const mainImg = document.querySelector('.product-detail-image');
            if (mainImg) mainImg.src = newImages[0];

            // Render lại list thumbnail
            const galleryContainer = document.getElementById('thumbnail-container');
            if (galleryContainer) {
                galleryContainer.innerHTML = '';
                newImages.forEach((imgSrc, index) => {
                    const wrapperDiv = document.createElement('div');
                    const imgTag = document.createElement('img');
                    imgTag.src = imgSrc;
                    imgTag.className = `img-fluid border rounded cursor-pointer gallery-thumb ${index === 0 ? 'border-primary' : ''}`;
                    imgTag.style.cssText = 'cursor: pointer; width: 100%; aspect-ratio: 1/1; object-fit: cover;';
                    imgTag.onclick = function() { window.changeMainImage(imgSrc, this); };
                    wrapperDiv.appendChild(imgTag);
                    galleryContainer.appendChild(wrapperDiv);
                });
            }
        }

        checkInventoryAndButtons();
    }

    // ==========================================
    // 3. KIỂM TRA TỒN KHO & BẬT/TẮT NÚT MUA
    // ==========================================
    function checkInventoryAndButtons() {
        const colorInput = document.querySelector('input[name="attribute_color"]:checked');
        const sizeInput = document.querySelector('input[name="attribute_size"]:checked');
        const addToCartBtn = document.getElementById('addToCartBtn');
        const stockDisplay = document.getElementById('stockDisplay');
        const stockCount = document.getElementById('stockCount');
        const qtyInput = document.getElementById('quantity');

        // Reset trạng thái nút
        addToCartBtn.disabled = true;
        addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Chọn Màu & Size';
        addToCartBtn.classList.remove('btn-danger');

        if (colorInput && sizeInput) {
            const color = colorInput.value;
            const size = sizeInput.value;

            // Cập nhật input hidden để gửi form
            document.getElementById('selectedColor').value = color;
            document.getElementById('selectedSize').value = size;

            const key = `${color}-${size}`;

            if (window.isTrackingInventory) {
                let stock = 0;
                let inventoryData = window.productInventory;
                
                // Fix lỗi parse JSON inventory nếu cần
                if (typeof inventoryData === 'string') {
                    try { 
                        inventoryData = JSON.parse(inventoryData); 
                    } catch(e) {
                        console.error('Parse inventory error:', e);
                    }
                }

                if (inventoryData && inventoryData[key] !== undefined) {
                    stock = parseInt(inventoryData[key]);
                }

                // Hiển thị tồn kho
                stockDisplay.style.display = 'block';

                if (stock > 0) {
                    // CÒN HÀNG
                    stockCount.textContent = stock + ' sản phẩm có sẵn';
                    stockCount.className = 'text-success fw-bold ms-2';

                    addToCartBtn.disabled = false;
                    addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng';

                    qtyInput.max = stock;
                    if(parseInt(qtyInput.value) > stock) qtyInput.value = stock;
                    if(parseInt(qtyInput.value) < 1) qtyInput.value = 1;

                } else {
                    // HẾT HÀNG
                    stockCount.textContent = 'Hết hàng';
                    stockCount.className = 'text-danger fw-bold ms-2';

                    addToCartBtn.textContent = 'Hết hàng';
                    addToCartBtn.classList.add('btn-danger');
                    qtyInput.value = 0;
                }
            } else {
                // KHÔNG TRACK KHO -> Luôn cho mua
                addToCartBtn.disabled = false;
                addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng';
                stockDisplay.style.display = 'none';
            }
        }
    }

    // ==========================================
    // 4. HIỂN THỊ TOAST THÔNG BÁO
    // ==========================================
    window.showToast = function(message, type = 'success') {
        const toast = document.getElementById('successToast');
        const toastMessage = document.getElementById('toastMessage');

        if(toast && toastMessage) {
            toastMessage.textContent = message;
            toast.classList.remove('error');
            if(type === 'error') toast.classList.add('error');

            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        } else {
            alert(message);
        }
    };

    // ==========================================
    // 5. EVENT LISTENERS
    // ==========================================

    // 5.1 Sự kiện chọn MÀU
    const colorInputs = document.querySelectorAll('input[name="attribute_color"]');
    colorInputs.forEach(input => {
        input.addEventListener('change', function() {
            onColorSelect(this.value);
        });
    });

    // 5.2 Sự kiện chọn SIZE
    const sizeInputs = document.querySelectorAll('input[name="attribute_size"]');
    sizeInputs.forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('selectedSize').value = this.value;
            checkInventoryAndButtons();
        });
    });

    // 5.3 Tăng giảm số lượng
    const qtyInput = document.getElementById('quantity');
    const increaseBtn = document.getElementById('increaseQty');
    const decreaseBtn = document.getElementById('decreaseQty');
    
    if (increaseBtn) {
        increaseBtn.addEventListener('click', function() {
            let val = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.max) || 99;
            if(val < max) qtyInput.value = val + 1;
        });
    }
    
    if (decreaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            let val = parseInt(qtyInput.value);
            if(val > 1) qtyInput.value = val - 1;
        });
    }

    // 5.4 ✨ SỰ KIỆN QUAN TRỌNG NHẤT: CLICK NÚT THÊM GIỎ HÀNG ✨
    const btnAddToCart = document.getElementById('addToCartBtn');
    if(btnAddToCart) {
        btnAddToCart.addEventListener('click', function(e) {
            e.preventDefault();

            // Kiểm tra lại lần cuối
            if(this.disabled) return;

            const productId = this.dataset.productId;
            const color = document.getElementById('selectedColor').value;
            const size = document.getElementById('selectedSize').value;
            const quantity = parseInt(qtyInput.value);

            if (!color || !size) {
                window.showToast('Vui lòng chọn Màu và Size!', 'error');
                return;
            }

            // Hiệu ứng loading
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
            this.disabled = true;

            // Gửi Ajax Request
            fetch(window.addToCartUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken
                },
                body: JSON.stringify({
                    product_id: productId,
                    color: color,
                    size: size,
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.showToast(data.message || 'Đã thêm vào giỏ hàng!');
                    
                    // Cập nhật số lượng giỏ hàng trên header nếu có hàm này
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.cart_count);
                    }
                } else {
                    window.showToast(data.message || 'Có lỗi xảy ra', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                window.showToast('Lỗi kết nối server', 'error');
            })
            .finally(() => {
                // Trả lại trạng thái nút
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    }
});