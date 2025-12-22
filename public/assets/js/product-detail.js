// ========================================
// PRODUCT DETAIL - PHIÊN BẢN CÓ CHÚ THÍCH
// File này xử lý toàn bộ tương tác trên trang chi tiết sản phẩm
// ========================================

// Lắng nghe sự kiện khi HTML tải xong hoàn toàn mới chạy JS
document.addEventListener('DOMContentLoaded', function() {
    
    // ==========================================
    // 1. CHỨC NĂNG ĐỔI ẢNH (GALLERY)
    // ==========================================
    // Hàm này được gọi khi click vào ảnh nhỏ (thumbnail)
    // src: đường dẫn ảnh lớn muốn hiển thị
    // thumbnailElement: chính cái thẻ ảnh nhỏ vừa được click
    window.changeMainImage = function(src, thumbnailElement) {
        // 1. Tìm ảnh lớn và đổi đường dẫn (src)
        const mainImg = document.querySelector('.product-detail-image');
        if (mainImg) mainImg.src = src;

        // 2. Xử lý viền xanh (active state) cho thumbnail
        // - Xóa viền của tất cả ảnh nhỏ khác
        document.querySelectorAll('.gallery-thumb').forEach(el => el.classList.remove('border-primary'));
        // - Thêm viền cho ảnh vừa được click
        if (thumbnailElement) thumbnailElement.classList.add('border-primary');
    };

    // ==========================================
    // 2. ✨ TỰ ĐỘNG CHỌN MÀU (UX IMPROVEMENT)
    // ==========================================
    const colorInputs = document.querySelectorAll('input[name="attribute_color"]');
    
    // Logic: Nếu sản phẩm chỉ có duy nhất 1 màu, người dùng không cần click chọn nữa
    // Hệ thống sẽ tự tick chọn luôn giúp họ.
    if (colorInputs.length === 1) {
        colorInputs[0].checked = true; // Đánh dấu ô radio
        onColorSelect(colorInputs[0].value); // Kích hoạt logic xử lý ảnh/kho của màu đó
    }

    // ==========================================
    // 3. XỬ LÝ LOGIC KHI NGƯỜI DÙNG CHỌN MÀU
    // ==========================================
    function onColorSelect(colorName) {
        // 1. Cập nhật giá trị vào input ẩn (để gửi form nếu cần)
        document.getElementById('selectedColor').value = colorName;

        // 2. LOGIC ĐỔI ẢNH THEO MÀU (QUAN TRỌNG)
        // Biến window.productImagesByColor được truyền từ Laravel Blade sang
        if (window.productImagesByColor && 
            window.productImagesByColor[colorName] && 
            window.productImagesByColor[colorName].length > 0) {
            
            const newImages = window.productImagesByColor[colorName];
            
            // a. Đổi ngay ảnh lớn thành ảnh đầu tiên của màu mới chọn
            const mainImg = document.querySelector('.product-detail-image');
            if (mainImg) mainImg.src = newImages[0];

            // b. Vẽ lại (Re-render) toàn bộ danh sách ảnh nhỏ (Thumbnail) bên dưới
            const galleryContainer = document.getElementById('thumbnail-container');
            if (galleryContainer) {
                galleryContainer.innerHTML = ''; // Xóa sạch ảnh cũ
                
                // Tạo ảnh mới từ danh sách ảnh của màu đã chọn
                newImages.forEach((imgSrc, index) => {
                    const wrapperDiv = document.createElement('div');
                    const imgTag = document.createElement('img');
                    
                    imgTag.src = imgSrc;
                    // Nếu là ảnh đầu tiên thì thêm viền xanh (border-primary)
                    imgTag.className = `img-fluid border rounded cursor-pointer gallery-thumb ${index === 0 ? 'border-primary' : ''}`;
                    imgTag.style.cssText = 'cursor: pointer; width: 100%; aspect-ratio: 1/1; object-fit: cover;';
                    
                    // Gắn sự kiện click đổi ảnh lớn cho ảnh nhỏ mới tạo
                    imgTag.onclick = function() { window.changeMainImage(imgSrc, this); };
                    
                    wrapperDiv.appendChild(imgTag);
                    galleryContainer.appendChild(wrapperDiv);
                });
            }
        }

        // 3. Kiểm tra lại tồn kho vì mỗi màu sẽ có số lượng khác nhau
        checkInventoryAndButtons();
    }

    // ==========================================
    // 4. KIỂM TRA TỒN KHO & QUẢN LÝ NÚT MUA HÀNG
    // ==========================================
    function checkInventoryAndButtons() {
        // Lấy màu và size đang được chọn
        const colorInput = document.querySelector('input[name="attribute_color"]:checked');
        const sizeInput = document.querySelector('input[name="attribute_size"]:checked');
        
        // Các element cần thao tác
        const addToCartBtn = document.getElementById('addToCartBtn');
        const stockDisplay = document.getElementById('stockDisplay');
        const stockCount = document.getElementById('stockCount');
        const qtyInput = document.getElementById('quantity');

        // BƯỚC 1: Reset trạng thái nút về mặc định (Khóa nút, chờ chọn)
        addToCartBtn.disabled = true;
        addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Chọn Màu & Size';
        addToCartBtn.classList.remove('btn-danger');

        // BƯỚC 2: Nếu đã chọn đủ cả Màu và Size
        if (colorInput && sizeInput) {
            const color = colorInput.value;
            const size = sizeInput.value;

            // Cập nhật input ẩn
            document.getElementById('selectedColor').value = color;
            document.getElementById('selectedSize').value = size;

            // Tạo key để tra cứu kho (VD: "Đen-L")
            const key = `${color}-${size}`;

            // Kiểm tra xem sản phẩm có bật chế độ theo dõi tồn kho không
            if (window.isTrackingInventory) {
                let stock = 0;
                let inventoryData = window.productInventory;
                
                // Parse JSON nếu dữ liệu tồn kho đang là chuỗi string
                if (typeof inventoryData === 'string') {
                    try { 
                        inventoryData = JSON.parse(inventoryData); 
                    } catch(e) {
                        console.error('Lỗi đọc dữ liệu kho:', e);
                    }
                }

                // Lấy số lượng tồn kho theo key
                if (inventoryData && inventoryData[key] !== undefined) {
                    stock = parseInt(inventoryData[key]);
                }

                // Hiển thị dòng thông báo tồn kho
                stockDisplay.style.display = 'block';

                if (stock > 0) {
                    // TRƯỜNG HỢP CÒN HÀNG
                    stockCount.textContent = stock + ' sản phẩm có sẵn';
                    stockCount.className = 'text-success fw-bold ms-2';
                    
                    addToCartBtn.disabled = false; // Mở khóa nút mua
                    addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng';
                    
                    // Giới hạn số lượng mua không được quá tồn kho
                    qtyInput.max = stock;
                    if(parseInt(qtyInput.value) > stock) qtyInput.value = stock;
                    if(parseInt(qtyInput.value) < 1) qtyInput.value = 1;
                } else {
                    // TRƯỜNG HỢP HẾT HÀNG
                    stockCount.textContent = 'Hết hàng';
                    stockCount.className = 'text-danger fw-bold ms-2';
                    
                    addToCartBtn.textContent = 'Hết hàng';
                    addToCartBtn.classList.add('btn-danger'); // Đổi nút sang màu đỏ
                    qtyInput.value = 0;
                }
            } else {
                // TRƯỜNG HỢP KHÔNG THEO DÕI KHO (Luôn cho mua)
                addToCartBtn.disabled = false;
                addToCartBtn.innerHTML = '<i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng';
                stockDisplay.style.display = 'none'; // Ẩn dòng thông báo kho
            }
        }
    }

    // ==========================================
    // 5. HIỂN THỊ TOAST (THÔNG BÁO GÓC MÀN HÌNH)
    // ==========================================
    window.showToast = function(message, type = 'success') {
        const toast = document.getElementById('successToast');
        const toastMessage = document.getElementById('toastMessage');

        if(toast && toastMessage) {
            toastMessage.textContent = message;
            
            // Reset class để xác định màu (xanh/đỏ)
            toast.classList.remove('error');
            if(type === 'error') toast.classList.add('error');
            
            // Hiển thị toast
            toast.classList.add('show');
            
            // Tự động ẩn sau 3 giây
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        } else {
            // Fallback: nếu không có HTML toast thì dùng alert của trình duyệt
            alert(message);
        }
    };

    // ==========================================
    // 6. KHỞI TẠO CAROUSEL (SẢN PHẨM TƯƠNG TỰ)
    // ==========================================
    const relatedCarousel = document.querySelector('#relatedProductsCarousel');
    // Chỉ chạy nếu có element carousel và thư viện Bootstrap đã load
    if (relatedCarousel && typeof bootstrap !== 'undefined') {
        new bootstrap.Carousel(relatedCarousel, {
            interval: false, // Tắt tự động chạy
            wrap: true       // Cho phép quay vòng
        });
    }

    // ==========================================
    // 7. CÁC SỰ KIỆN (EVENT LISTENERS)
    // ==========================================

    // A. SỰ KIỆN CHỌN MÀU (Radio button changed)
    colorInputs.forEach(input => {
        input.addEventListener('change', function() {
            onColorSelect(this.value); // Gọi hàm xử lý logic màu
        });
    });

    // B. SỰ KIỆN CHỌN SIZE (Radio button changed)
    const sizeInputs = document.querySelectorAll('input[name="attribute_size"]');
    sizeInputs.forEach(input => {
        input.addEventListener('change', function() {
            document.getElementById('selectedSize').value = this.value;
            checkInventoryAndButtons(); // Kiểm tra lại kho khi đổi size
        });
    });

    // C. LOGIC TĂNG GIẢM SỐ LƯỢNG (+ / -)
    const qtyInput = document.getElementById('quantity');
    const increaseBtn = document.getElementById('increaseQty');
    const decreaseBtn = document.getElementById('decreaseQty');
    
    if (increaseBtn) {
        increaseBtn.addEventListener('click', function() {
            let val = parseInt(qtyInput.value);
            let max = parseInt(qtyInput.max) || 99; // Lấy max từ tồn kho (nếu có)
            if(val < max) qtyInput.value = val + 1;
        });
    }
    
    if (decreaseBtn) {
        decreaseBtn.addEventListener('click', function() {
            let val = parseInt(qtyInput.value);
            if(val > 1) qtyInput.value = val - 1; // Không cho giảm dưới 1
        });
    }

    // D. SỰ KIỆN CLICK NÚT "THÊM VÀO GIỎ HÀNG" (AJAX)
    const btnAddToCart = document.getElementById('addToCartBtn');
    if(btnAddToCart) {
        btnAddToCart.addEventListener('click', function(e) {
            e.preventDefault(); // Ngăn form submit reload trang

            if(this.disabled) return; // Nếu nút đang khóa thì không làm gì

            // Lấy dữ liệu cần thiết
            const productId = this.dataset.productId;
            const color = document.getElementById('selectedColor').value;
            const size = document.getElementById('selectedSize').value;
            const quantity = parseInt(qtyInput.value);

            // Validation phía client
            if (!color || !size) {
                window.showToast('Vui lòng chọn Màu và Size!', 'error');
                return;
            }

            // Hiệu ứng Loading (đổi chữ thành icon xoay)
            const originalText = this.innerHTML;
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Đang xử lý...';
            this.disabled = true; // Khóa nút để tránh click nhiều lần

            // Gửi dữ liệu về Server (Laravel Controller)
            fetch(window.addToCartUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': window.csrfToken // Token bảo mật của Laravel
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
                    // Thành công: Hiện thông báo + Cập nhật số trên icon giỏ hàng
                    window.showToast(data.message || 'Đã thêm vào giỏ hàng!');
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.cart_count);
                    }
                } else {
                    // Thất bại (VD: Hết hàng server-side check)
                    window.showToast(data.message || 'Có lỗi xảy ra', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                window.showToast('Lỗi kết nối server', 'error');
            })
            .finally(() => {
                // Dù thành công hay thất bại cũng trả lại trạng thái ban đầu cho nút
                this.innerHTML = originalText;
                this.disabled = false;
            });
        });
    }
});