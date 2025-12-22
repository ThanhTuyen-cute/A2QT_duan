@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
@endphp

<style>
@import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&display=swap');

body { font-family: 'Lora', serif; }

.create-product-wrapper {
    background: #f4f5f7;
    min-height: 100vh;
    padding: 2rem 0;
}

.form-section {
    background: white;
    border: 2px solid #000;
    padding: 2rem;
    margin-bottom: 2rem;
}

.section-title {
    font-size: 1.3rem;
    font-weight: 700;
    text-transform: uppercase;
    border-bottom: 2px solid #000;
    padding-bottom: 0.75rem;
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.form-control, .form-select {
    border: 2px solid #000;
    border-radius: 0;
    padding: 0.75rem;
}

.form-control:focus, .form-select:focus {
    border-color: #000;
    box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.1);
}

.btn-submit {
    background: #000;
    color: white;
    padding: 1rem 3rem;
    border: none;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    width: 100%;
}

.btn-submit:hover {
    background: #333;
    transform: translateY(-2px);
}

.checkbox-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
    gap: 0.75rem;
}

.checkbox-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem;
    border: 2px solid #ddd;
    cursor: pointer;
    transition: all 0.2s;
}

.checkbox-item:has(input:checked) {
    background: #000;
    color: white;
    border-color: #000;
}

.checkbox-item input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.color-dot {
    display: inline-block;
    width: 22px;
    height: 22px;
    border: 2px solid #000;
    margin-right: 8px;
    border-radius: 50%;
}

.image-preview-box {
    width: 100%;
    max-width: 400px;
    height: 400px;
    border: 2px dashed #000;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 1rem;
    background: #f8f9fa;
    position: relative;
}

.image-preview-box img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}

.upload-status {
    position: absolute;
    top: 10px;
    right: 10px;
    padding: 0.5rem 1rem;
    background: rgba(0,0,0,0.8);
    color: white;
    font-size: 0.85rem;
    font-weight: 700;
    border-radius: 4px;
}

.upload-status.uploading { background: #ffc107; color: #000; }
.upload-status.success { background: #28a745; }
.upload-status.error { background: #dc3545; }

.alert-danger {
    background: #f8d7da;
    border: 2px solid #dc3545;
    color: #721c24;
    padding: 1rem;
    margin-bottom: 1rem;
}

.btn-back {
    background: white;
    color: #000;
    border: 2px solid #000;
    padding: 0.6rem 1.5rem;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s;
}

.btn-back:hover {
    background: #000;
    color: white;
}

.gallery-preview {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 1rem;
}

.gallery-item {
    position: relative;
    width: 100px;
    height: 100px;
}

.gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border: 2px solid #000;
}

.remove-gallery-btn {
    position: absolute;
    top: -8px;
    right: -8px;
    background: #dc3545;
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    cursor: pointer;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>

<div class="create-product-wrapper">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('admin.products.manage') }}" class="btn-back">
                <i class="bi bi-arrow-left me-2"></i>Quay Lại Quản Lý
            </a>
        </div>

        <h1 class="page-title mb-4" style="font-size: 2rem; font-weight: 700; text-transform: uppercase;">
            Chỉnh Sửa Sản Phẩm
        </h1>

        @if($errors->any())
            <div class="alert-danger">
                <strong>Lỗi:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" id="editProductForm">
            @csrf
            @method('PUT')

            {{-- INPUT ẨN: Được điền sẵn giá trị cũ từ Database ($product->...) --}}
            <input type="hidden" name="thumb_url" id="thumbUrl" value="{{ old('thumb_url', $product->images['default'] ?? '') }}">
            {{-- GALLERY: Nếu có ảnh cũ, encode nó thành JSON để JS xử lý tiếp --}}
            <input type="hidden" name="gallery_urls" id="galleryUrls" value="{{ old('gallery_urls', json_encode($product->images['gallery'] ?? [])) }}">
            <input type="hidden" name="color_images_map" id="colorImagesMap" value="{{ old('color_images_map', json_encode($product->images['colors'] ?? [])) }}">

            {{-- THÔNG TIN CƠ BẢN --}}
            <div class="form-section">
                <h2 class="section-title">Thông Tin Cơ Bản</h2>

                <div class="mb-3">
                    <label class="form-label">Tên Sản Phẩm <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required 
                           value="{{ old('name', $product->name) }}">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Danh Mục <span class="text-danger">*</span></label>
                        <select name="category_slug" id="categorySelect" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            @foreach(config('menu', []) as $catSlug => $catData)
                                <option value="{{ $catSlug }}" {{ old('category_slug', $product->category_slug) == $catSlug ? 'selected' : '' }}>
                                    {{ $catData['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Loại Sản Phẩm</label>
                        <select name="subcategory_slug" id="subcategorySelect" class="form-select">
                            <option value="">Chọn danh mục trước</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Giá Gốc (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" required min="0" step="1000"
                               value="{{ old('price', $product->price) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giá Sale (VNĐ)</label>
                        <input type="number" name="sale_price" class="form-control" min="0" step="1000"
                               value="{{ old('sale_price', $product->sale_price) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô Tả Ngắn</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô Tả Chi Tiết</label>
                    <textarea name="long_description" class="form-control" rows="6">{{ old('long_description', $product->long_description) }}</textarea>
                </div>
            </div>

            {{-- MÀU SẮC --}}
            <div class="form-section">
                <h2 class="section-title">Màu Sắc</h2>
                <div class="checkbox-grid" id="colorCheckboxGrid">
                    @php
                        $selectedColors = old('colors', $product->colors ?? []);
                    @endphp
                    @foreach(config('color', []) as $colorName => $colorHex)
                        <label class="checkbox-item">
                            <input type="checkbox" name="colors[]" value="{{ $colorName }}"
                                   {{ in_array($colorName, $selectedColors) ? 'checked' : '' }}>
                            <span class="color-dot" style="background: {{ $colorHex }};"></span>
                            <span>{{ $colorName }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- KÍCH THƯỚC --}}
            <div class="form-section">
                <h2 class="section-title">Kích Thước</h2>
                <div class="checkbox-grid">
                    @php
                        $selectedSizes = old('sizes', $product->sizes ?? []);
                    @endphp
                    @foreach(['S', 'M', 'L', 'XL', 'XXL', 'Free Size'] as $size)
                        <label class="checkbox-item">
                            <input type="checkbox" name="sizes[]" value="{{ $size }}"
                                   {{ in_array($size, $selectedSizes) ? 'checked' : '' }}>
                            <span>{{ $size }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- ✨ HÌNH ẢNH - UPLOAD SUPABASE --}}
            <div class="form-section">
                <h2 class="section-title">Hình Ảnh</h2>
                
                <div class="mb-3">
                    <label class="form-label">Ảnh Đại Diện <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" accept="image/*" id="imageInput">
                    <small class="text-muted">Định dạng: JPG, PNG, WEBP. Tối đa 2MB</small>
                </div>
                
                <div class="image-preview-box" id="imagePreview">
                    @if($product->images['default'] ?? false)
                        <img src="{{ ProductHelper::getImageUrl($product) }}" alt="Preview">
                    @else
                        <span class="text-muted">Chưa có ảnh</span>
                    @endif
                </div>

                <div class="mt-4">
                    <label class="form-label">Album Ảnh Chi Tiết (Tùy chọn)</label>
                    <input type="file" class="form-control" accept="image/*" multiple id="galleryInput">
                    <small class="text-muted">Chọn nhiều ảnh. Mỗi ảnh tối đa 2MB</small>
                    <div id="galleryStatus" class="mt-2 text-muted small"></div>
                    
                    {{-- PREVIEW ẢNH CŨ: --}}
                    <div class="gallery-preview" id="galleryPreview">
                        @if(isset($product->images['gallery']) && is_array($product->images['gallery']))
                            @foreach($product->images['gallery'] as $fileName)
                                <div class="gallery-item" data-file="{{ $fileName }}">
                                    <img src="{{ rtrim(env('SUPABASE_PRODUCT_BASE_URL'), '/') }}/{{ $fileName }}" alt="Gallery">
                                    <button type="button" class="remove-gallery-btn" onclick="removeGalleryImage(this, '{{ $fileName }}')">×</button>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>

            {{-- QUẢN LÝ KHO --}}
            <div class="form-section">
                <h2 class="section-title">Quản Lý Kho</h2>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="track_inventory" 
                           id="trackInventory" {{ old('track_inventory', $product->track_inventory) ? 'checked' : '' }}>
                    <label class="form-check-label" for="trackInventory">
                        Theo dõi tồn kho
                    </label>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số Lượng Tổng</label>
                    <input type="number" name="total_stock" class="form-control" min="0" 
                           value="{{ old('total_stock', $product->total_stock) }}">
                    <small class="text-muted">
                        Hệ thống sẽ tự động phân bổ đều cho các tổ hợp màu-size
                    </small>
                </div>
            </div>

            {{-- TAGS --}}
            <div class="form-section">
                <h2 class="section-title">Tùy Chọn Khác</h2>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_visible" 
                           id="isVisible" {{ old('is_visible', $product->is_visible) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isVisible">
                        Hiển thị sản phẩm
                    </label>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_new_arrival" 
                           id="isNewArrival" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isNewArrival">
                        Đánh dấu "Sản phẩm mới"
                    </label>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="form-section">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="bi bi-check-circle me-2"></i>CẬP NHẬT SẢN PHẨM
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// ==========================================
// ✨ SUPABASE UPLOAD LOGIC
// ==========================================

const BUCKET_NAME = '{{ env("SUPABASE_PRODUCT_BUCKET") }}';
const SUPABASE_BASE_URL = "{{ rtrim(env('SUPABASE_PRODUCT_BASE_URL', ''), '/') }}";
//rtim: Hàm này cắt bỏ dấu / thừa ở cuối đường dẫn (nếu có) để tránh lỗi

// 1. UPLOAD ẢNH ĐẠI DIỆN
document.getElementById('imageInput').addEventListener('change', async function(e) {
    const file = e.target.files[0]; // Lấy file đầu tiên người dùng chọn
    if (!file) return; // Nếu chưa chọn gì thì thôi, thoát luôn.
    
    // Kiểm tra dung lượng: 2MB = 2 * 1024 * 1024 bytes
    if (file.size > 2 * 1024 * 1024) {
        alert('❌ File quá lớn! Tối đa 2MB');
        this.value = ''; // Xóa file vừa chọn khỏi ô input
        return; // Dừng lại, không làm gì tiếp
    }
    
    const preview = document.getElementById('imagePreview');
    
    try {
        // Hiện dòng chữ "Đang upload..."
        preview.innerHTML = '<span class="upload-status uploading">⏳ Đang upload...</span>';
        
        // FileReader giúp đọc file từ máy tính người dùng để hiển thị lên trình duyệt
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview"> 
                <span class="upload-status uploading">⏳ Đang upload...</span>
            `;
            // Khi đọc xong, nhét cái ảnh (e.target.result) vào thẻ <img>
        };
        reader.readAsDataURL(file); // Bắt đầu đọc file
        

        // Tạo tên file mới: Ghép thời gian hiện tại (Date.now) + tên file gốc (đã thay khoảng trắng bằng dấu _)
        // Mục đích: Tránh trùng tên file (ví dụ 2 người cùng up 'anh.jpg').
        const fileName = `${Date.now()}_${file.name.replace(/\s+/g, '_')}`;
        
        // Gọi Supabase để upload
        const { data, error } = await supabase.storage
            .from(BUCKET_NAME) // Vào đúng bucket
            .upload(`imgs/${fileName}`, file, { // Upload vào thư mục imgs/
                cacheControl: '3600',
                upsert: false // false nghĩa là nếu trùng tên thì báo lỗi chứ không ghi đè
            });
        
        // Nếu lỗi thì báo lỗi
        if (error) {
            console.error('Upload error:', error);
            preview.innerHTML = '<span class="upload-status error">❌ Lỗi upload</span>';
            alert('❌ Lỗi upload: ' + error.message);
            return;
        }
        
        // QUAN TRỌNG NHẤT: Lưu tên file vào input ẩn
        // Laravel sẽ đọc giá trị từ input có id="thumbUrl" này khi bấm nút Lưu.
        document.getElementById('thumbUrl').value = fileName;
        
        // Thông báo thành công
        preview.querySelector('.upload-status').className = 'upload-status success';
        preview.querySelector('.upload-status').textContent = '✅ Upload thành công';
        
        // Tự tắt thông báo sau 2 giây
        setTimeout(() => {
            const statusEl = preview.querySelector('.upload-status');
            if (statusEl) statusEl.remove();
        }, 2000);
        
        
    } catch (err) {
        // Bắt lỗi hệ thống (ví dụ mất mạng)
        console.error('Error:', err);
        preview.innerHTML = '<span class="upload-status error">❌ Lỗi upload</span>';
        alert('❌ Có lỗi xảy ra khi upload ảnh');
    }
});

// --- LOGIC 2: UPLOAD THÊM ẢNH MỚI VÀO GALLERY ---
document.getElementById('galleryInput').addEventListener('change', async function(e) {
    const files = Array.from(e.target.files); // Chuyển danh sách file thành Mảng để lặp
    if (files.length === 0) return;
    
    const statusDiv = document.getElementById('galleryStatus');
    // LẤY DANH SÁCH ẢNH CŨ:
    // Đọc từ input ẩn #galleryUrls (đang là chuỗi JSON), chuyển thành Mảng JS.
    // Nếu rỗng thì khởi tạo mảng rỗng [].
    const uploadedFileNames = JSON.parse(document.getElementById('galleryUrls').value || '[]');
    let successCount = 0; // Đếm số ảnh thành công
    let failCount = 0;   // Đếm số ảnh lỗi
    
    try {
        statusDiv.innerHTML = `<span class="text-warning">⏳ Đang upload ${files.length} ảnh...</span>`;
        
        // VÒNG LẶP: Xử lý từng file một
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            // Check dung lượng từng file
            if (file.size > 2 * 1024 * 1024) {
                console.warn(`File ${file.name} quá lớn! Bỏ qua.`);
                failCount++;
                continue;
            }
            
            // Tạo tên file (thêm số i để đảm bảo không trùng nếu up nhiều ảnh giống nhau 1 lúc)
            const fileName = `${Date.now()}_${i}_${file.name.replace(/\s+/g, '_')}`;
            
            // Upload lên Supabase (y hệt phần Avatar)
            const { data, error } = await supabase.storage
                .from(BUCKET_NAME)
                .upload(`imgs/${fileName}`, file, {
                    cacheControl: '3600',
                    upsert: false
                });
            
            if (error) {
                console.error(`Upload error for ${file.name}:`, error);
                failCount++;
                continue;
            }
            // QUAN TRỌNG: Nối tên file mới vào mảng danh sách ảnh (bao gồm cả ảnh cũ)
            uploadedFileNames.push(fileName);
            successCount++;
            
            // Cập nhật dòng trạng thái "Đã upload 1/5 ảnh..."
            statusDiv.innerHTML = `<span class="text-info">⏳ Đã upload ${successCount}/${files.length} ảnh...</span>`;
        }
        
        // CẬP NHẬT INPUT ẨN:
        // Biến mảng JS thành chuỗi JSON (VD: '["anh1.jpg", "anh2.jpg"]') để gửi về Laravel
        document.getElementById('galleryUrls').value = JSON.stringify(uploadedFileNames);
        
        // Hiển thị kết quả cuối cùng & Vẽ lại ảnh ra màn hình
        if (successCount > 0) {
            statusDiv.innerHTML = `<span class="text-success">✅ Đã upload ${successCount} ảnh thành công!</span>`;
            renderGalleryPreview(); // Gọi hàm vẽ ảnh
        }
        if (failCount > 0) {
            statusDiv.innerHTML += `<span class="text-danger ms-2">⚠️ ${failCount} ảnh thất bại</span>`;
        }
        
    } catch (err) {
        console.error('Error:', err);
        statusDiv.innerHTML = '<span class="text-danger">❌ Có lỗi xảy ra khi upload gallery</span>';
    }
});

// 3. RENDER GALLERY PREVIEW
function renderGalleryPreview() {
    const container = document.getElementById('galleryPreview');
    // Lấy danh sách tên file từ Input ẩn
    const fileNames = JSON.parse(document.getElementById('galleryUrls').value || '[]');
    
    container.innerHTML = ''; // Xóa sạch ảnh cũ trên giao diện để vẽ lại từ đầu
    
    // Lặp qua từng tên file để tạo HTML
    fileNames.forEach(fileName => {
        const div = document.createElement('div');
        div.className = 'gallery-item'; // Class CSS để chỉnh đẹp
        div.dataset.file = fileName;  // Lưu tên file vào thuộc tính data để tí dễ tìm

        // Lưu tên file vào thuộc tính data để tí dễ tìm
        div.innerHTML = `
            <img src="${SUPABASE_BASE_URL}/${fileName}" alt="Gallery">
            <button type="button" class="remove-gallery-btn" onclick="removeGalleryImage(this, '${fileName}')">×</button>
        `;
        container.appendChild(div); // Nhét vào khung chứa
    });
}

// --- LOGIC 1: XÓA ẢNH TRONG GALLERY ---
function removeGalleryImage(button, fileName) {

    // 1. Lấy danh sách ảnh hiện tại từ input ẩn (đang dạng chuỗi JSON)
    let fileNames = JSON.parse(document.getElementById('galleryUrls').value || '[]');

    // 2. Lọc bỏ tên file cần xóa khỏi mảng
    // Giữ lại tất cả ảnh có tên KHÁC với fileName đang muốn xóa

    fileNames = fileNames.filter(f => f !== fileName);
    // 3. Cập nhật lại mảng mới vào input ẩn
    document.getElementById('galleryUrls').value = JSON.stringify(fileNames);
    // 4. Xóa cái khung ảnh đó khỏi giao diện người dùng
    button.closest('.gallery-item').remove();
    // -> Ảnh trên Supabase vẫn còn (để an toàn), chỉ xóa tham chiếu trong Database thôi.
}

// Lấy toàn bộ cấu hình menu từ Laravel chuyển sang biến JS
const menuConfig = @json(config('menu', []));
// Lấy giá trị danh mục con cũ (nếu đang edit sản phẩm)
const oldSubcategory = "{{ old('subcategory_slug', $product->subcategory_slug) }}";

// Khi người dùng đổi danh mục cha -> Gọi hàm update
document.getElementById('categorySelect').addEventListener('change', function() {
    updateSubcategories(this.value);
});

// Chạy 1 lần ngay khi vào trang (để load danh mục con cho sản phẩm đang edit)
if (document.getElementById('categorySelect').value) {
    updateSubcategories(document.getElementById('categorySelect').value);
}

function updateSubcategories(categorySlug) {
    const select = document.getElementById('subcategorySelect');
    select.innerHTML = '<option value="">Chọn loại sản phẩm</option>';
    
    // Nếu danh mục cha có tồn tại và có danh mục con (categories)
    if (categorySlug && menuConfig[categorySlug] && menuConfig[categorySlug].categories) {
        // Lặp qua từng nhóm danh mục con
        menuConfig[categorySlug].categories.forEach(group => {
            // Tạo thẻ <optgroup> (nhóm)
            const optgroup = document.createElement('optgroup');
            optgroup.label = group.title;
            
            // Lặp qua từng item trong nhóm
            if (group.items) {
                group.items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.slug;
                    option.textContent = item.name;
                    // QUAN TRỌNG: Nếu item này trùng với subcategory cũ của sản phẩm
                    // thì đánh dấu nó là đang chọn (selected)
                    if (item.slug === oldSubcategory) option.selected = true;
                    optgroup.appendChild(option);
                });
            }
            select.appendChild(optgroup);
        });
    }
}

// 5. SUBMIT FORM
document.getElementById('editProductForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    // Khóa nút lại ngay lập tức sau khi bấm
    submitBtn.disabled = true;
    // Đổi chữ để báo hiệu đang xử lý
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang lưu vào database...';
    // Form sẽ tiếp tục được gửi đi (submit) về server sau dòng này
});
</script>
@endpush

@endsection