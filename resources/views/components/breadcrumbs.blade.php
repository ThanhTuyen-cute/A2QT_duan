@if(isset($breadcrumbs) && is_array($breadcrumbs) && count($breadcrumbs) > 0)
    {{-- Khung chứa Breadcrumbs, có thể dùng container-fluid nếu muốn sát mép --}}
    <div class="breadcrumb-container py-3 border-bottom mb-4">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="margin-left: -50px">
                    @foreach ($breadcrumbs as $name => $url)
                        {{-- Kiểm tra xem có phải là mục cuối cùng không --}}
                        @if ($url)
                            <li class="breadcrumb-item">
                                {{-- text-uppercase để phù hợp với style chung của bạn --}}
                                <a href="{{ $url }}" class="text-decoration-none text-muted small text-uppercase">{{ $name }}</a>
                            </li>
                        @else
                            {{-- Mục cuối cùng (tên sản phẩm) --}}
                            <li class="breadcrumb-item active" style="color: #122C4F " aria-current="page">
                                <strong class="small text-uppercase">{{ $name }}</strong>
                            </li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        </div>
    </div>
@else
    {{-- Nếu không có breadcrumbs, có thể hiển thị title nếu cần --}}
    @if(isset($title))
        <div class="container py-3"><h1 class="mb-0">{{ $title }}</h1></div>
    @endif
@endif
