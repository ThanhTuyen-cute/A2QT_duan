@extends('app')

@section('content')

<div class="create-product-wrapper">
    <div class="container">
        <div class="mb-4">
            <a href="{{ route('admin.dashboard') }}" class="btn-back">
                <i class="bi bi-arrow-left me-2"></i>Quay Lại Dashboard
            </a>
        </div>

        <h1 class="page-title mb-4" style="font-size: 2rem; font-weight: 700; text-transform: uppercase;">
            Thêm Sản Phẩm Mới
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

        <form action="{{ route('admin.products.store') }}" method="POST" id="createProductForm">
            @csrf

            {{-- ✨ INPUT ẨN ĐỂ LƯU URLs TỪ SUPABASE --}}
            <input type="hidden" name="thumb_url" id="thumbUrl">
            <input type="hidden" name="gallery_urls" id="galleryUrls">
            {{-- Đây là cái túi để anh trợ lý Javascript 
            nhét "Mã số ảnh" vào sau khi upload xong. 
            Khi bấm nút Lưu, Laravel sẽ đọc dữ liệu từ 2 cái túi này. --}}

            {{-- THÔNG TIN CƠ BẢN --}}
            <div class="form-section">
                <h2 class="section-title">Thông Tin Cơ Bản</h2>

                <div class="mb-3">
                    <label class="form-label">Tên Sản Phẩm <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required 
                           value="{{ old('name') }}"
                           placeholder="Ví dụ: Áo Thun Cotton Basic">
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Danh Mục <span class="text-danger">*</span></label>
                        <select name="category_slug" id="categorySelect" class="form-select" required>
                            <option value="">Chọn danh mục</option>
                            @foreach(config('menu', []) as $catSlug => $catData)
                                <option value="{{ $catSlug }}" {{ old('category_slug') == $catSlug ? 'selected' : '' }}>
                                    {{ $catData['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Loại Sản Phẩm <span class="text-danger">*</span></label>
                        <select name="subcategory_slug" id="subcategorySelect" class="form-select" required>
                            <option value="">Chọn danh mục trước</option>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Giá Gốc (VNĐ) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" required min="0" step="1000"
                               value="{{ old('price') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Giá Sale (VNĐ)</label>
                        <input type="number" name="sale_price" class="form-control" min="0" step="1000"
                               value="{{ old('sale_price') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô Tả Ngắn</label>
                    <textarea name="description" class="form-control" rows="3" 
                              placeholder="Mô tả sơ lược hiển thị ở card">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô Tả Chi Tiết</label>
                    <textarea name="long_description" class="form-control" rows="6" 
                              placeholder="- Chất liệu:&#10;- Thiết kế:&#10;- Hướng dẫn bảo quản:">{{ old('long_description') }}</textarea>
                </div>
            </div>

            {{-- MÀU SẮC --}}
            <div class="form-section">
                <h2 class="section-title">Màu Sắc</h2>
                <div class="checkbox-grid">
                    @foreach(config('color', []) as $colorName => $colorHex)
                        <label class="checkbox-item">
                            <input type="checkbox" name="colors[]" value="{{ $colorName }}"
                                   {{ in_array($colorName, old('colors', [])) ? 'checked' : '' }}>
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
                    @foreach(['S', 'M', 'L', 'XL', 'XXL', 'Free Size'] as $size)
                        <label class="checkbox-item">
                            <input type="checkbox" name="sizes[]" value="{{ $size }}"
                                   {{ in_array($size, old('sizes', [])) ? 'checked' : '' }}>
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
                    <input type="file" class="form-control" accept="image/*" required id="imageInput">
                    <small class="text-muted">Định dạng: JPG, PNG, WEBP. Tối đa 2MB</small>
                </div>
                
                <div class="image-preview-box" id="imagePreview">
                    <span class="text-muted">Chưa có ảnh</span>
                </div>

                <div class="mt-4">
                    <label class="form-label">Album Ảnh Chi Tiết (Tùy chọn)</label>
                    <input type="file" class="form-control" accept="image/*" multiple id="galleryInput">
                    <small class="text-muted">Chọn nhiều ảnh. Mỗi ảnh tối đa 2MB</small>
                    <div id="galleryStatus" class="mt-2 text-muted small"></div>
                </div>
            </div>

            {{-- QUẢN LÝ KHO --}}
            <div class="form-section">
                <h2 class="section-title">Quản Lý Kho</h2>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="track_inventory" 
                           id="trackInventory" checked>
                    <label class="form-check-label" for="trackInventory">
                        Theo dõi tồn kho
                    </label>
                </div>

                <div id="inventoryInput" class="mb-3">
                    <label class="form-label">Số Lượng Tổng</label>
                    <input type="number" name="total_stock" class="form-control" min="0" 
                           value="{{ old('total_stock', 100) }}">
                    <small class="text-muted">
                        Hệ thống sẽ tự động phân bổ đều cho các tổ hợp màu-size
                    </small>
                </div>
            </div>

            {{-- TAGS --}}
            <div class="form-section">
                <h2 class="section-title">Tùy Chọn Khác</h2>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="is_new_arrival" 
                           id="isNewArrival" {{ old('is_new_arrival') ? 'checked' : '' }}>
                    <label class="form-check-label" for="isNewArrival">
                        Đánh dấu "Sản phẩm mới"
                    </label>
                </div>
            </div>

            {{-- SUBMIT --}}
            <div class="form-section">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="bi bi-check-circle me-2"></i>LƯU SẢN PHẨM
                </button>
            </div>
        </form>
    </div>
</div>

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

.btn-submit:disabled {
    background: #666;
    cursor: not-allowed;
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

.upload-status.uploading {
    background: #ffc107;
    color: #000;
}

.upload-status.success {
    background: #28a745;
}

.upload-status.error {
    background: #dc3545;
}

.color-dot {
    display: inline-block;
    width: 22px;
    height: 22px;
    border: 2px solid #000;
    margin-right: 8px;
    border-radius: 50%;
}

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
</style>


@push('scripts')
<script>
// ==========================================
// ✨ SUPABASE UPLOAD LOGIC - SIMPLIFIED
// Upload trực tiếp vào imgs/ (không dùng subfolder)
// ==========================================

const BUCKET_NAME = '{{ env("SUPABASE_PRODUCT_BUCKET") }}';

// 1. UPLOAD ẢNH ĐẠI DIỆN
document.getElementById('imageInput').addEventListener('change', async function(e) {
    const file = e.target.files[0];
    if (!file) return;
    
    // Kiểm tra size
    if (file.size > 2 * 1024 * 1024) {
        alert('❌ File quá lớn! Tối đa 2MB');
        this.value = '';
        return;
    }
    
    const preview = document.getElementById('imagePreview');
    
    try {
        // Hiển thị trạng thái uploading
        preview.innerHTML = '<span class="upload-status uploading">⏳ Đang upload...</span>';
        
        // 2. Hiển thị ảnh xem trước (Preview) ngay lập tức cho người dùng đỡ sốt ruột
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" alt="Preview">
                <span class="upload-status uploading">⏳ Đang upload...</span>
            `;
        };
        reader.readAsDataURL(file);
        
        // Upload trực tiếp vào imgs/ 
        const fileName = `${Date.now()}_${file.name.replace(/\s+/g, '_')}`;
        
        const { data, error } = await supabase.storage
            .from(BUCKET_NAME)
            .upload(`imgs/${fileName}`, file, {
                cacheControl: '3600',
                upsert: false
            });
        
        if (error) {
            console.error('Upload error:', error);
            preview.innerHTML = '<span class="upload-status error">❌ Lỗi upload</span>';
            alert('❌ Lỗi upload: ' + error.message);
            return;
        }
        
        // Lấy public URL
        const { data: { publicUrl } } = supabase.storage
            .from(BUCKET_NAME)
            .getPublicUrl(`imgs/${fileName}`);
        
        // 4. QUAN TRỌNG NHẤT:
        // Sau khi upload thành công, lấy tên file điền vào "Túi Bí Mật"
        document.getElementById('thumbUrl').value = fileName;
        
        // Cập nhật trạng thái thành công
        preview.querySelector('.upload-status').className = 'upload-status success';
        preview.querySelector('.upload-status').textContent = '✅ Upload thành công';
        
        console.log('✅ Uploaded thumb:', fileName); 
        console.log('📎 Public URL:', publicUrl);
        
        // Ẩn status sau 2 giây
        setTimeout(() => {
            const statusEl = preview.querySelector('.upload-status');
            if (statusEl) statusEl.remove();
        }, 2000);
        
    } catch (err) {
        console.error('Error:', err);
        preview.innerHTML = '<span class="upload-status error">❌ Lỗi upload</span>';
        alert('❌ Có lỗi xảy ra khi upload ảnh');
    }
});

// 2. UPLOAD GALLERY
document.getElementById('galleryInput').addEventListener('change', async function(e) {
    const files = Array.from(e.target.files);
    if (files.length === 0) return;
    
    const statusDiv = document.getElementById('galleryStatus');
    const uploadedFileNames = []; // Tạo một cái giỏ rỗng để chứa tên các ảnh
    let successCount = 0;
    let failCount = 0;
    
    try {
        statusDiv.innerHTML = `<span class="text-warning">⏳ Đang upload ${files.length} ảnh...</span>`;
        
        // Chạy vòng lặp qua từng tấm ảnh người dùng chọn
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            if (file.size > 2 * 1024 * 1024) {
                console.warn(`File ${file.name} quá lớn! Bỏ qua.`);
                failCount++;
                continue;
            }
            
            //  Upload trực tiếp vào imgs/
            const fileName = `${Date.now()}_${i}_${file.name.replace(/\s+/g, '_')}`;
            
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
            
            // Chỉ lưu tên file
            // Upload xong tấm nào, bỏ tên tấm đó vào giỏ
            uploadedFileNames.push(fileName);
            successCount++;
            
            // Cập nhật progress
            statusDiv.innerHTML = `<span class="text-info">⏳ Đã upload ${successCount}/${files.length} ảnh...</span>`;
        }
        
        // LƯU DANH SÁCH TÊN FILE (JSON format)
        // QUAN TRỌNG:
        // Biến cái giỏ (Mảng Array) thành một chuỗi văn bản (JSON String)
        // Ví dụ: ["anh1.jpg", "anh2.jpg"] -> biến thành chữ -> '["anh1.jpg", "anh2.jpg"]'
        // Rồi nhét vào "Túi Bí Mật" số 2 (#galleryUrls)
        document.getElementById('galleryUrls').value = JSON.stringify(uploadedFileNames);
        
        // Hiển thị kết quả
        if (successCount > 0) {
            statusDiv.innerHTML = `<span class="text-success">✅ Đã upload ${successCount} ảnh thành công!</span>`;
        }
        if (failCount > 0) {
            statusDiv.innerHTML += `<span class="text-danger ms-2">⚠️ ${failCount} ảnh thất bại</span>`;
        }
        
        console.log(`✅ Uploaded gallery: ${successCount} success, ${failCount} failed`);
        console.log('Gallery FileNames:', uploadedFileNames);
        
    } catch (err) {
        console.error('Error:', err);
        statusDiv.innerHTML = '<span class="text-danger">❌ Có lỗi xảy ra khi upload gallery</span>';
    }
});

// 3. KIỂM TRA TRƯỚC KHI SUBMIT
document.getElementById('createProductForm').addEventListener('submit', function(e) {
    // Kiểm tra xem trong "Túi Bí Mật" đã có mã số ảnh chưa
    const thumbUrl = document.getElementById('thumbUrl').value;
    
    if (!thumbUrl) {
        // Nếu túi rỗng (tức là chưa upload xong hoặc chưa chọn ảnh)
        e.preventDefault(); // CHẶN LẠI NGAY! Không cho gửi form đi.
        alert('⚠️ Vui lòng đợi ảnh đại diện upload xong!');
        return false;
    }
    
    // Nếu OK hết, khóa nút lại để tránh bấm 2 lần
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang lưu vào database...';
});

// ==========================================
// DYNAMIC SUBCATEGORY 
// ==========================================
const menuConfig = @json(config('menu', []));
const oldSubcategory = "{{ old('subcategory_slug') }}";

document.getElementById('categorySelect').addEventListener('change', function() {
    updateSubcategories(this.value);
});

if (document.getElementById('categorySelect').value) {
    updateSubcategories(document.getElementById('categorySelect').value);
}

function updateSubcategories(categorySlug) {
    const select = document.getElementById('subcategorySelect');
    select.innerHTML = '<option value="">Chọn loại sản phẩm</option>';
    
    if (categorySlug && menuConfig[categorySlug] && menuConfig[categorySlug].categories) {
        menuConfig[categorySlug].categories.forEach(group => {
            const optgroup = document.createElement('optgroup');
            optgroup.label = group.title;
            
            if (group.items) {
                group.items.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.slug;
                    option.textContent = item.name;
                    if (item.slug === oldSubcategory) option.selected = true;
                    optgroup.appendChild(option);
                });
            }
            select.appendChild(optgroup);
        });
    }
}
</script>
@endpush

@endsection