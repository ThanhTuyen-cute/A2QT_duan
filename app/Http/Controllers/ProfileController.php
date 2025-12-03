<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

// --- BỔ SUNG CÁC DÒNG NÀY VÀO ĐÂY ---
use Illuminate\Support\Facades\Auth;      // Để dùng Auth::user()
use Illuminate\Support\Facades\Hash;      // Để dùng Hash::check(), Hash::make()
use Illuminate\Validation\Rules\Password; // Để dùng Password::min(8)

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('profile', [
            'user' => $user
        ]);
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */ // 2. Thêm dòng này để fix gạch đỏ IDE
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'gender' => 'nullable|in:male,female,other',
            'birthday' => 'nullable|date',
        ]);

        $data = $request->only(['name', 'phone', 'gender', 'birthday']);

        // 3. Đảm bảo bạn đã thêm các trường trên vào $fillable trong Model User
        $user->update($data);

        return redirect()->route('profile.index')->with('success', 'Cập nhật thông tin thành công!');
    }

    public function updatePassword(Request $request)
    {
        // 1. Validate dữ liệu đầu vào
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Password::min(8)], // password_confirmation tự động check
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.min' => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        // 2. Kiểm tra mật khẩu cũ có đúng không
        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không chính xác.']);
        }

        // 3. Cập nhật mật khẩu mới
       /** @var \App\Models\User $user */  // <-- Dòng này giúp IDE hiểu đây là Model User
        $user = Auth::user();
        
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
}