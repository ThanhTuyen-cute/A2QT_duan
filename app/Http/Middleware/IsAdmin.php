<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        // ✅ 1. Lấy user ra một biến riêng
        $user = Auth::user();

        // ✅ 2. Thêm dòng "PHPDoc" này để "bảo" VS Code
        // Dòng này báo cho IDE biết $user chắc chắn là App\Models\User
        /** @var \App\Models\User $user */

        // ✅ 3. Dùng biến $user (sẽ không còn gạch đỏ)
        if (!$user->isAdmin()) {
            abort(403, 'Bạn không có quyền truy cập trang này');
        }

        return $next($request);
    }
}