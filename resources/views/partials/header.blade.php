@php
    $menuData = config('menu');
    use Illuminate\Support\Facades\Auth; 
    use App\Models\Cart;
    $cartCount = Auth::check() ? Cart::where('user_id', Auth::id())->sum('quantity') : 0;
    $displayStyle = $cartCount > 0 ? 'inline' : 'none';
    
    // Xác định trang hiện tại để highlight menu
    $currentRoute = Route::currentRouteName();
    $currentCategory = request()->segment(2); // Lấy segment thứ 2 của URL (nam, nu, phu-kien)
@endphp

<header>
    {{-- Topbar --}}
    <div class="topbar">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <div class="welcome-text">
                <span>Chào mừng bạn đến với <strong>A2QT</strong></span>
            </div>
            <div class="top-links">
                <a href="{{ route('about') }}">Giới thiệu</a>
                <a href="{{ route('contact.show') }}">Liên hệ</a>
                <span><i class="bi bi-telephone me-1"></i>000 2222 6666</span>
            </div>
        </div>
    </div>

    {{-- Main Header --}}
    <div class="header">
        <div class="main-nav">
            
            <button class="mobile-menu-toggle d-lg-none me-2" type="button" aria-label="Menu">
                <i class="bi bi-list" style="font-size: 24px; color: #333;"></i>
            </button>

            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ env('SUPABASE_PRODUCT_BASE_URL') }}logo_black.png" alt="logo">
                </a>
            </div>

            <nav class="d-none d-lg-block">
                <ul class="nav-menu">
                    {{-- New Arrival --}}
                    <li class="nav-item {{ $currentRoute === 'products.new-arrivals' ? 'active' : '' }}">
                        <a href="{{ route('products.new-arrivals') }}" class="nav-link">New Arrival</a>
                    </li>
                    
                    {{-- Sale --}}
                    <li class="nav-item {{ $currentRoute === 'products.sales' ? 'active' : '' }}">
                        <a href="{{ route('products.sales') }}" class="nav-link">Sale</a>
                    </li>

                    {{-- Dynamic menu items --}}
                    @foreach($menuData as $slug => $data)
                    <li class="nav-item {{ $currentCategory === $slug ? 'active' : '' }}" data-target="content-{{ $slug }}">
                        <a href="#" class="nav-link">{{ $data['label'] }}</a>
                    </li>
                    @endforeach
                </ul>
            </nav>

            {{-- Mega Dropdown (DESKTOP ONLY) --}}
            <div class="mega-dropdown-container d-none d-lg-block">
                <button class="mega-close-btn" aria-label="Đóng menu">
                    <i class="bi bi-x-lg"></i>
                </button>

                <div class="mega-content-wrapper">
                    @foreach($menuData as $catSlug => $catData)
                    <div id="content-{{ $catSlug }}" class="mega-content-item">
                        <div class="mega-content">
                            <div class="mega-categories">
                                @foreach($catData['categories'] as $category)
                                <div class="mega-category">
                                    <h3 class="category-title">{{ $category['title'] }}</h3>
                                    <ul class="category-items">
                                        @foreach($category['items'] as $item)
                                        <li>
                                            <a href="{{ route('products.subcategory', ['category' => $catSlug, 'subcategory' => $item['slug']]) }}">
                                                {{ $item['name'] }}
                                            </a>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- RIGHT SECTION --}}
            <div class="header-right">
                {{-- LIVE SEARCH FORM --}}
                <form class="search-form" action="{{ route('products.search') }}" method="GET" id="searchForm">
                    <div class="search-container position-relative">
                        <input 
                            type="text" 
                            name="q" 
                            id="searchInput"
                            placeholder="Tìm kiếm..." 
                            value="{{ request('q') }}"
                            autocomplete="off"
                        >
                        <button type="submit" id="searchSubmitBtn">
                            <i class="bi bi-search"></i>
                        </button>
                        
                        {{-- Loading spinner --}}
                        <div class="search-loading" id="searchLoading" style="display: none;">
                            <div class="spinner-border spinner-border-sm text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        
                        {{-- Dropdown kết quả live search --}}
                        <div class="search-dropdown" id="searchDropdown">
                            <div class="search-results" id="searchResults"></div>
                        </div>
                    </div>
                </form>

                <div class="icons">
                    @auth
                        <div class="dropdown">
                            <a href="#" role="button" id="accountDropdown" data-bs-toggle="dropdown" aria-expanded="false" class="header-avatar-toggle position-relative">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}" class="header-avatar-icon">
                                @else
                                    <i class="bi bi-person" style="font-size: 25px;"></i>
                                @endif
                                
                                @if(Auth::user()->isAdmin())
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                                        style="font-size: 0.6rem; padding: 0.2em 0.4em;">ADMIN</span>
                                @endif
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountDropdown">
                                <li>
                                    <a class="dropdown-item dropdown-profile-header" href="{{ route('profile.index') }}">
                                        <div class="profile-avatar">
                                            @if(Auth::user()->avatar)
                                                <img src="{{ Auth::user()->avatar }}" alt="{{ Auth::user()->name }}">
                                            @else
                                                <i class="bi bi-person-circle" style="font-size: 36px; color: #6c757d;"></i>
                                            @endif
                                        </div>
                                        <div class="profile-info">
                                            <span class="profile-name">{{ Auth::user()->name }}</span>
                                            <span class="profile-subtext">Xem tài khoản của bạn</span>
                                        </div>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                
                                @if(Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item text-primary fw-bold" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-shield-lock me-2"></i>Quản trị Admin
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                @endif

                                <li>
                                    <a class="dropdown-item" href="{{ route('orders.index') }}">
                                        <i class="bi bi-person me-2"></i>Đơn hàng của tôi
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('wishlist.index') }}">
                                        <i class="bi bi-bag me-2"></i>Yêu thích
                                    </a>
                                </li>
                                <li>
                                    <button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#themeModal">
                                        <i class="bi bi-palette me-2"></i>Chủ đề
                                    </button>
                                </li>

                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item" style="font-size: 20px">
                                            <i class="bi bi-box-arrow-right me-2"></i>Đăng xuất
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}">
                            <i class="bi bi-person" style="font-size: 25px;"></i>
                        </a>
                    @endauth
                    
                    <a href="{{ route('cart.index') }}" class="position-relative ms-1">
                        <i class="bi bi-cart3 fs-4"></i>
                        @auth
                            <span class="position-absolute top-12 start-100 translate-middle badge rounded-pill bg-danger text-white" 
                                id="cart-badge"
                                style="font-size: 0.8rem; padding: 0.1em 0.5em; line-height: 1; display: {{ $displayStyle }};">
                                {{ $cartCount }}
                            </span>
                        @endauth
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="mobile-menu-overlay"></div>
    <div class="mobile-side-menu">
        <div class="mobile-menu-header">
            <span class="fw-bold fs-5">DANH MỤC</span>
            <button class="close-menu-btn"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="mobile-menu-content">
            <ul class="list-unstyled">
                {{-- Static Links --}}
                <li class="mobile-menu-item">
                    <a href="{{ route('products.new-arrivals') }}" class="mobile-link text-danger fw-bold">NEW ARRIVAL</a>
                </li>
                <li class="mobile-menu-item">
                    <a href="{{ route('products.sales') }}" class="mobile-link text-danger fw-bold">SALE</a>
                </li>

                {{-- Dynamic Links (Logic được fix lại theo đúng cấu trúc file gốc) --}}
                @foreach($menuData as $slug => $data)
                    <li class="mobile-menu-item">
                        <div class="d-flex justify-content-between align-items-center" data-bs-toggle="collapse" data-bs-target="#mobile-sub-{{ $slug }}" aria-expanded="false">
                            <span class="mobile-link fw-bold">{{ $data['label'] }}</span>
                            <span class="toggle-submenu"><i class="bi bi-chevron-down"></i></span>
                        </div>
                        
                        {{-- Submenu Accordion --}}
                        <div class="collapse mobile-submenu-collapse" id="mobile-sub-{{ $slug }}">
                            <ul class="mobile-submenu list-unstyled ps-3 mt-2">
                                @foreach($data['categories'] as $category)
                                    {{-- Group Title (Ví dụ: Áo, Quần) --}}
                                    <li class="mobile-group-title text-muted text-uppercase mt-2 mb-1" style="font-size: 12px; font-weight: 700;">
                                        {{ $category['title'] }}
                                    </li>
                                    
                                    {{-- Items (Ví dụ: Áo thun, Áo khoác) --}}
                                    @foreach($category['items'] as $item)
                                        <li class="py-1">
                                            <a href="{{ route('products.subcategory', ['category' => $slug, 'subcategory' => $item['slug']]) }}" class="text-dark text-decoration-none" style="font-size: 14px;">
                                                {{ $item['name'] }}
                                            </a>
                                        </li>
                                    @endforeach
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach

                {{-- Other Links --}}
                <li class="mobile-menu-item mt-3 border-top pt-3">
                    <a href="{{ route('about') }}" class="mobile-link"><i class="bi bi-info-circle me-2"></i>Giới thiệu</a>
                </li>
                <li class="mobile-menu-item">
                    <a href="{{ route('contact.show') }}" class="mobile-link"><i class="bi bi-telephone me-2"></i>Liên hệ</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="modal fade" id="themeModal" tabindex="-1" aria-labelledby="themeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="themeModalLabel">
                        <i class="bi bi-palette me-2"></i>Chọn chủ đề
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="theme-options-grid">
                        <button class="theme-option-card" data-theme="default">
                            <div class="theme-color-preview" style="background: linear-gradient(135deg, #000000 0%, #333333 100%);"></div>
                            <span class="theme-name">Mặc định</span>
                            <i class="bi bi-check-circle-fill theme-check"></i>
                        </button>
                        <button class="theme-option-card" data-theme="red">
                            <div class="theme-color-preview" style="background: #630100; "></div>
                            <span class="theme-name">Đỏ</span>
                            <i class="bi bi-check-circle-fill theme-check"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

{{-- Scripts --}}
<script src="{{ asset('assets/js/header.js') }}"></script>

{{-- SCRIPT CHO MOBILE MENU (Mới thêm) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Logic 3 gạch
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const sideMenu = document.querySelector('.mobile-side-menu');
    const overlay = document.querySelector('.mobile-menu-overlay');
    const closeBtn = document.querySelector('.close-menu-btn');
    const body = document.body;

    function openMenu() {
        sideMenu.classList.add('active');
        overlay.classList.add('active');
        body.style.overflow = 'hidden';
    }

    function closeMenu() {
        sideMenu.classList.remove('active');
        overlay.classList.remove('active');
        body.style.overflow = '';
    }

    if (menuToggle) menuToggle.addEventListener('click', openMenu);
    if (closeBtn) closeBtn.addEventListener('click', closeMenu);
    if (overlay) overlay.addEventListener('click', closeMenu);

    // Xử lý icon xoay khi bấm mở submenu
    const menuItems = document.querySelectorAll('.mobile-menu-item > div[data-bs-toggle="collapse"]');
    menuItems.forEach(item => {
        item.addEventListener('click', function() {
            const icon = this.querySelector('.bi-chevron-down');
            if (icon) {
                // Toggle class rotate hoặc thay đổi icon nếu muốn
                // Ở đây dùng css transition cho mượt (cần thêm class rotate trong css)
                this.classList.toggle('expanded');
            }
        });
    });
});
</script>

{{-- LIVE SEARCH SCRIPT (Code cũ của chụy giữ nguyên) --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchDropdown = document.getElementById('searchDropdown');
    const searchResults = document.getElementById('searchResults');
    const searchLoading = document.getElementById('searchLoading');
    const searchForm = document.getElementById('searchForm');
    
    let debounceTimer;
    let currentRequest = null;
    
    function highlightKeyword(text, keyword) {
        if (!keyword) return text;
        const regex = new RegExp(`(${keyword})`, 'gi');
        return text.replace(regex, '<mark class="search-highlight">$1</mark>');
    }
    
    function renderResults(data) {
        if (!data.success || data.results.length === 0) {
            searchResults.innerHTML = `
                <div class="search-empty">
                    <i class="bi bi-search"></i>
                    <p>Không tìm thấy sản phẩm phù hợp</p>
                </div>
            `;
            return;
        }
        
        let html = '<div class="search-items">';
        
        data.results.forEach(product => {
            const discountBadge = product.has_discount 
                ? `<span class="search-discount-badge">-${Math.round((1 - product.price / product.original_price) * 100)}%</span>` 
                : '';
            
            const priceHtml = product.has_discount
                ? `<span class="search-price-sale">${product.price_formatted}</span>
                   <del class="search-price-original">${product.original_price_formatted}</del>`
                : `<span class="search-price">${product.price_formatted}</span>`;
            
            html += `
                <a href="${product.url}" class="search-item">
                    <img src="${product.image}" alt="${product.name}" class="search-item-image">
                    <div class="search-item-info">
                        <h6 class="search-item-name">${highlightKeyword(product.name, data.query)}</h6>
                        <div class="search-item-category">${product.category} • ${product.subcategory}</div>
                        <div class="search-item-price">
                            ${priceHtml}
                            ${discountBadge}
                        </div>
                    </div>
                </a>
            `;
        });
        
        html += '</div>';
        
        if (data.has_more) {
            html += `
                <div class="search-view-all">
                    <a href="/products/search?q=${encodeURIComponent(data.query)}" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-arrow-right-circle me-1"></i> Xem tất cả ${data.count}+ kết quả
                    </a>
                </div>
            `;
        }
        
        searchResults.innerHTML = html;
    }
    
    function performSearch(keyword) {
        if (keyword.length < 1) {
            searchDropdown.style.display = 'none';
            return;
        }
        
        if (currentRequest) {
            currentRequest.abort();
        }
        
        searchLoading.style.display = 'block';
        searchDropdown.style.display = 'block';
        searchResults.innerHTML = '<div class="search-loading-text">Đang tìm kiếm...</div>';
        
        currentRequest = new AbortController();
        
        fetch(`/api/products/search?q=${encodeURIComponent(keyword)}`, {
            signal: currentRequest.signal
        })
        .then(response => response.json())
        .then(data => {
            searchLoading.style.display = 'none';
            renderResults(data);
        })
        .catch(error => {
            if (error.name === 'AbortError') {
                console.log('Request bị hủy');
            } else {
                console.error('Lỗi:', error);
                searchLoading.style.display = 'none';
                searchResults.innerHTML = `
                    <div class="search-error">
                        <i class="bi bi-exclamation-circle"></i>
                        <p>Có lỗi xảy ra. Vui lòng thử lại.</p>
                    </div>
                `;
            }
        })
        .finally(() => {
            currentRequest = null;
        });
    }
    
    if(searchInput) {
        searchInput.addEventListener('input', function(e) {
            const keyword = e.target.value.trim();
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                performSearch(keyword);
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchDropdown.contains(e.target)) {
                searchDropdown.style.display = 'none';
            }
        });

        searchInput.addEventListener('focus', function() {
            if (searchResults.innerHTML.trim() !== '') {
                searchDropdown.style.display = 'block';
            }
        });
    }
    
    if(searchForm) {
        searchForm.addEventListener('submit', function() {
            searchDropdown.style.display = 'none';
        });
    }
});
</script>
{{-- Theme Switcher --}}
<script src="{{ asset('assets/js/theme-switcher.js') }}"></script>