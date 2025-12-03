@extends('app')

@section('content')

@php
    use App\Helpers\ProductHelper;
@endphp

<style>
@import url('https://fonts.googleapis.com/css2?family=Lora:wght@400;600;700&display=swap');
body { font-family: 'Lora', serif; }
.create-product-wrapper { background: #f4f5f7; min-height: 100vh; padding: 2rem 0; }
.form-section { background: white; border: 2px solid #000; padding: 2rem; margin-bottom: 2rem; }
.section-title { font-size: 1.3rem; font-weight: 700; text-transform: uppercase; border-bottom: 2px solid #000; padding-bottom: 0.75rem; margin-bottom: 1.5rem; }
.form-label { font-weight: 600; text-transform: uppercase; font-size: 0.9rem; margin-bottom: 0.5rem; }
.form-control, .form-select { border: 2px solid #000; border-radius: 0; padding: 0.75rem; }
.form-control:focus, .form-select:focus { border-color: #000; box-shadow: 0 0 0 0.2rem rgba(0,0,0,0.1); }
.btn-submit { background: #000; color: white; padding: 1rem 3rem; border: none; border-radius: 0; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; transition: background 0.3s; }
.btn-submit:hover { background: var(--color-brand); color: #000; }
.gallery-item { position: relative; }
.gallery-item .remove-gallery-btn {
    position: absolute;
    top: -5px;
    right: -5px;
    background: white;
    border: 1px solid #000;
    border-radius: 50%;
    padding: 0.25rem;
    line-height: 0;
    font-size: 0.5rem;
    opacity: 1;
}
.remove-gallery-btn:hover { background: #eee; }

</style>

<div class="create-product-wrapper">
    <div class="container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="page-title">Chỉnh Sửa Sản Phẩm</h1>
            <a href="{{ route('admin.products.manage') }}" class="btn btn-outline-dark">
                <i class="bi bi-arrow-left me-2"></i>Quản Lý Sản Phẩm
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 rounded-0">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
            @csrf
            @method('PUT')
            
            <div class="row">
                {{-- CỘT TRÁI: THÔNG TIN CƠ BẢN --}}
                <div class="col-lg-8">
                    
                    {{-- THÔNG TIN CƠ BẢN --}}
                    <div class="form-section">
                        <h3 class="section-title">Thông Tin Cơ Bản</h3>
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Tên Sản Phẩm (*)</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="short_description" class="form-label">Mô Tả Ngắn</label>
                            <textarea class="form-control" id="short_description" name="short_description" rows="3">{{ old('short_description', $product->short_description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Mô Tả Chi Tiết</label>
                            <textarea class="form-control" id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    {{-- THUỘC TÍNH VÀ KHO HÀNG --}}
                    <div class="form-section">
                        <h3 class="section-title">Thuộc Tính & Kho Hàng</h3>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="price" class="form-label">Giá Bán (*)</label>
                                <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" required>
                            </div>
                            <div class="col-md-6">
                                <label for="sale_price" class="form-label">Giá Khuyến Mãi (Tùy chọn)</label>
                                <input type="number" class="form-control" id="sale_price" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" min="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="total_stock" class="form-label">Tổng Số Lượng Tồn Kho (*)</label>
                            <input type="number" class="form-control" id="total_stock" name="total_stock" value="{{ old('total_stock', $product->total_stock) }}" min="0" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="colorsInput" class="form-label">Màu Sắc (JSON Array)</label>
                            <textarea class="form-control" id="colorsInput" name="colors" rows="2">{{ old('colors', json_encode($product->colors ?? [], JSON_UNESCAPED_UNICODE)) }}</textarea>
                            <div class="form-text small">VD: ["Trắng", "Đen", "Xanh"]</div>
                        </div>

                        <div class="mb-3">
                            <label for="sizesInput" class="form-label">Kích Cỡ (JSON Array)</label>
                            <textarea class="form-control" id="sizesInput" name="sizes" rows="2">{{ old('sizes', json_encode($product->sizes ?? [], JSON_UNESCAPED_UNICODE)) }}</textarea>
                            <div class="form-text small">VD: ["S", "M", "L", "XL"]</div>
                        </div>
                        
                        <div class="row mt-4">
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_visible" id="isVisible" {{ old('is_visible', $product->is_visible) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isVisible">Hiển thị sản phẩm</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="is_new_arrival" id="isNewArrival" {{ old('is_new_arrival', $product->is_new_arrival) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="isNewArrival">Sản phẩm mới</label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="track_inventory" id="trackInventory" {{ old('track_inventory', $product->track_inventory) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="trackInventory">Theo dõi kho hàng</label>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- CỘT PHẢI: PHÂN LOẠI & HÌNH ẢNH --}}
                <div class="col-lg-4">
                    
                    {{-- PHÂN LOẠI --}}
                    <div class="form-section mb-4">
                        <h3 class="section-title">Phân Loại</h3>
                        
                        <div class="mb-3">
                            <label for="categorySelect" class="form-label">Danh Mục Chính (*)</label>
                            <select class="form-select" id="categorySelect" name="category_slug" required>
                                <option value="">Chọn danh mục</option>
                                @foreach(config('menu') as $slug => $item)
                                    <option value="{{ $slug }}" {{ old('category_slug', $product->category_slug) == $slug ? 'selected' : '' }}>
                                        {{ $item['title'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subcategorySelect" class="form-label">Loại Sản Phẩm</label>
                            <select class="form-select" id="subcategorySelect" name="subcategory_slug">
                                <option value="">Chọn loại sản phẩm</option>
                                </select>
                        </div>
                    </div>

                    {{-- HÌNH ẢNH --}}
                    <div class="form-section mb-4" id="imagesSection">
                        <h3 class="section-title">Hình Ảnh Sản Phẩm</h3>
                        
                        @php
                            // Lấy giá trị map hiện tại từ DB (hoặc old input)
                            $current_color_images_map = $product->images['colors'] ?? [];
                            $color_json = json_encode(old('color_images_map', $current_color_images_map), JSON_UNESCAPED_UNICODE);
                            
                            // Lấy tên file của ảnh default hiện tại để truyền vào JS preview
                            $default_file_name = old('thumb_url', $product->images['default'] ?? '');
                            $initial_thumb_url = ProductHelper::getImageUrl($product);
                        @endphp
                        <input type="hidden" name="color_images_map" id="colorImagesMap" value="{{ $color_json }}">

                        <div class="mb-4">
                            <label class="form-label">Ảnh Đại Diện Chính (*)</label>
                            <div class="d-flex align-items-center gap-3">
                                <img id="thumbPreview" src="{{ $initial_thumb_url }}" alt="Ảnh đại diện" class="img-thumbnail" style="width: 100px; height: 100px; object-fit: cover;">
                                <button type="button" class="btn btn-outline-dark btn-sm" onclick="triggerSupabaseUpload('thumb')">
                                    <i class="bi bi-upload me-2"></i>Chọn/Upload Ảnh
                                </button>
                            </div>
                            <input type="hidden" name="thumb_url" id="thumbUrl" value="{{ $default_file_name }}">
                            @error('thumb_url')<div class="text-danger small">{{ $message }}</div>@enderror
                        </div>
                        
                        <hr>

                        <h4 class="section-title" style="font-size: 1.1rem;">Ảnh Chi Tiết Theo Màu</h4>
                        <div id="colorImageMapping" class="mb-4">
                            </div>
                        <p class="text-muted small mt-2">Dữ liệu lấy từ trường "Màu Sắc" phía trên.</p>
                        
                        <hr>

                        <div class="mb-4">
                            <h4 class="section-title" style="font-size: 1.1rem;">Ảnh Gallery Chung (Tùy chọn)</h4>
                            <div id="galleryContainer" class="d-flex flex-wrap gap-2 mb-2">
                                @php
                                    $current_gallery = old('gallery_urls', $product->images['gallery'] ?? []);
                                    // Chuyển mảng file name sang URL để preview
                                    $gallery_urls_for_preview = [];
                                    $baseUrl = rtrim(env('SUPABASE_PRODUCT_BASE_URL', ''), '/');
                                    
                                    if(is_array($current_gallery)){
                                        foreach($current_gallery as $file_name){
                                            $gallery_urls_for_preview[] = $baseUrl . '/' . ltrim($file_name, '/');
                                        }
                                    }
                                @endphp
                                @if(is_array($current_gallery))
                                    @foreach($current_gallery as $index => $file_name)
                                        <div class="gallery-item position-relative" data-file="{{ $file_name }}">
                                            <img src="{{ $gallery_urls_for_preview[$loop->index] ?? '' }}" alt="Gallery image" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                            <button type="button" class="btn-close remove-gallery-btn" aria-label="Close" onclick="removeGalleryImage(this, '{{ $file_name }}')"></button>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="triggerSupabaseUpload('gallery')">
                                <i class="bi bi-upload me-2"></i>Thêm Ảnh Gallery Chung
                            </button>
                            <input type="hidden" name="gallery_urls" id="galleryUrls" 
                                value="{{ old('gallery_urls', json_encode($current_gallery, JSON_UNESCAPED_UNICODE)) }}">
                        </div>
                        
                        @error('gallery_urls')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>

                </div>
            </div>

            <div class="text-end mt-4">
                <button type="submit" class="btn btn-submit">Cập Nhật Sản Phẩm</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// ==========================================
// THÔNG TIN HIỆN TẠI VÀ BIẾN TOÀN CỤC
// ==========================================
// Lấy Base URL từ PHP để xây dựng đường dẫn preview
const SUPABASE_BASE_URL = "{{ rtrim(env('SUPABASE_PRODUCT_BASE_URL', ''), '/') }}";
// Lấy danh sách màu hiện tại từ input (JSON string)
let currentColors = [];
try {
    currentColors = JSON.parse(document.getElementById('colorsInput').value || '[]');
    if (!Array.isArray(currentColors)) currentColors = [];
} catch (e) {
    console.error("Lỗi parsing colorsInput:", e);
    currentColors = [];
}
// Lấy Map ảnh theo màu hiện tại từ trường ẩn
let colorImagesMap = {};
try {
    colorImagesMap = JSON.parse(document.getElementById('colorImagesMap').value || '{}');
} catch (e) {
    console.error("Lỗi parsing colorImagesMap:", e);
    colorImagesMap = {};
}

// ==========================================
// LOGIC GALLERY CHUNG
// ==========================================

function renderGalleryImages() {
    const container = document.getElementById('galleryContainer');
    const galleryUrlsInput = document.getElementById('galleryUrls');
    if (!container || !galleryUrlsInput) return;

    let fileNames = JSON.parse(galleryUrlsInput.value || '[]');
    let html = '';
    
    fileNames.forEach(fileName => {
        const imageUrl = SUPABASE_BASE_URL + '/' + fileName.replace(/^\/+/, '');
        html += `
            <div class="gallery-item position-relative" data-file="${fileName}">
                <img src="${imageUrl}" alt="Gallery image" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                <button type="button" class="btn-close remove-gallery-btn" aria-label="Close" 
                    onclick="removeGalleryImage(this, '${fileName}')"></button>
            </div>
        `;
    });

    container.innerHTML = html;
}

function removeGalleryImage(button, fileName) {
    let galleryUrlsInput = document.getElementById('galleryUrls');
    let fileNames = JSON.parse(galleryUrlsInput.value || '[]');
    
    fileNames = fileNames.filter(f => f !== fileName);
    galleryUrlsInput.value = JSON.stringify(fileNames);
    
    // Xóa element khỏi DOM và render lại
    button.closest('.gallery-item').remove();
}

// ==========================================
// ✨ LOGIC QUẢN LÝ ẢNH THEO MÀU (MỚI)
// ==========================================

function updateColorImageMap(colorName, fileName, action = 'add') {
    if (!colorImagesMap[colorName]) {
        colorImagesMap[colorName] = [];
    }

    if (action === 'add') {
        // Tránh trùng lặp
        if (!colorImagesMap[colorName].includes(fileName)) {
            colorImagesMap[colorName].push(fileName);
        }
    } else if (action === 'remove') {
        colorImagesMap[colorName] = colorImagesMap[colorName].filter(f => f !== fileName);
        if (colorImagesMap[colorName].length === 0) {
            delete colorImagesMap[colorName];
        }
    }

    // Cập nhật trường ẩn
    document.getElementById('colorImagesMap').value = JSON.stringify(colorImagesMap);
    // Render lại giao diện
    renderColorImageMapping();
}

function removeColorImage(button, colorName, fileName) {
    // Xóa khỏi Map
    updateColorImageMap(colorName, fileName, 'remove');
}

function renderColorImageMapping() {
    const container = document.getElementById('colorImageMapping');
    if (!container) return;
    
    let html = '';
    
    if (currentColors.length === 0) {
        container.innerHTML = '<p class="text-muted small">Vui lòng nhập màu sắc ở trường "Màu Sắc" phía trên để quản lý ảnh theo màu.</p>';
        return;
    }

    // Lặp qua từng màu đã chọn
    currentColors.forEach(color => {
        // Lấy danh sách ảnh của màu này (nếu có)
        const fileNames = colorImagesMap[color] || [];

        html += `
            <div class="border p-3 mb-3 bg-light rounded-1">
                <p class="fw-bold mb-2 d-flex justify-content-between align-items-center">
                    Màu: 
                    <span style="display: inline-block; width: 15px; height: 15px; border-radius: 50%; border: 1px solid #000;" 
                          title="Mã màu sẽ được thêm ở helper/CSS sau"
                          ></span>
                    ${color}
                </p>
                <div class="d-flex flex-wrap gap-2 mb-2 color-gallery-preview" id="preview-${color.replace(/\s/g, '_')}">
        `;
        
        // Hiển thị ảnh hiện tại cho màu này
        fileNames.forEach(fileName => {
            const imageUrl = SUPABASE_BASE_URL + '/' + fileName.replace(/^\/+/, '');

            html += `
                <div class="gallery-item position-relative" data-file="${fileName}">
                    <img src="${imageUrl}" alt="Ảnh ${color}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                    <button type="button" class="btn-close remove-gallery-btn" aria-label="Close" 
                        onclick="removeColorImage(this, '${color}', '${fileName}')"></button>
                </div>
            `;
        });

        html += `
                </div>
                <button type="button" class="btn btn-outline-info btn-sm mt-2" 
                    onclick="triggerSupabaseUpload('color', '${color}')">
                    <i class="bi bi-images me-2"></i>Thêm Ảnh Cho Màu "${color}"
                </button>
            </div>
        `;
    });

    container.innerHTML = html;
}

// ==========================================
// 4. LOGIC XỬ LÝ UPLOAD CHUNG (Cần được gọi bởi hàm Upload của bạn)
// ==========================================

/**
 * Hàm này cần được gọi khi quá trình upload ảnh thành công (từ Supabase API)
 * @param {string} target - 'thumb', 'gallery', hoặc 'color'
 * @param {string | null} colorName - Tên màu nếu target là 'color'
 * @param {string} fileName - Tên file tương đối trả về từ Supabase (VD: Ao_khoac_nu_trang_1.jpg)
 */
window.handleUploadSuccess = function(target, colorName = null, fileName) {
    if (target === 'thumb') {
        document.getElementById('thumbUrl').value = fileName;
        document.getElementById('thumbPreview').src = SUPABASE_BASE_URL + '/' + fileName.replace(/^\/+/, '');
    } else if (target === 'gallery') {
        // Logic thêm vào galleryUrls
        let galleryUrlsInput = document.getElementById('galleryUrls');
        let galleryUrls = JSON.parse(galleryUrlsInput.value || '[]');
        if (!galleryUrls.includes(fileName)) {
            galleryUrls.push(fileName);
        }
        galleryUrlsInput.value = JSON.stringify(galleryUrls);
        
        renderGalleryImages();
    } else if (target === 'color' && colorName) {
        // ✨ THÊM VÀO MAP ẢNH THEO MÀU
        updateColorImageMap(colorName, fileName, 'add');
    }
}

// 5. LOGIC THEO DÕI SỰ THAY ĐỔI CỦA MÀU SẮC
document.getElementById('colorsInput').addEventListener('change', function() {
    try {
        currentColors = JSON.parse(this.value || '[]');
        if (!Array.isArray(currentColors)) currentColors = [];
    } catch (e) {
        currentColors = [];
    }
    // Render lại giao diện Map ảnh theo màu khi danh sách màu thay đổi
    renderColorImageMapping();
});


// 6. LOGIC KHỞI TẠO
document.addEventListener('DOMContentLoaded', function() {
    // 1. Render giao diện ảnh theo màu và gallery chung khi trang load
    renderColorImageMapping(); 
    renderGalleryImages(); 

    // 2. Tái tạo lại trạng thái gallery chung (vì nó được render lại từ PHP)
    // Cần phải render lại từ JS để gắn đúng sự kiện remove
    renderGalleryImages(); 

    // 3. Khởi tạo Subcategory
    // ==========================================
    // DYNAMIC SUBCATEGORY (Giữ nguyên)
    // ==========================================
    const menuConfig = @json(config('menu', []));
    const oldSubcategory = "{{ old('subcategory_slug', $product->subcategory_slug) }}";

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
});
</script>
@endpush

@endsection