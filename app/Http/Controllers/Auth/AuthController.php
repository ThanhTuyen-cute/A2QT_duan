<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    // ==========================================
    // ĐĂNG KÝ
    // ==========================================
    
    /**
     * Hiển thị form đăng ký.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Xử lý đăng ký người dùng mới.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email đã được sử dụng',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải có ít nhất 8 ký tự',
            'password.confirmed' => 'Mật khẩu xác nhận không khớp',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Đăng ký thành công! Chào mừng bạn đến với A2QT Shop.');
    }

    // ==========================================
    // ĐĂNG NHẬP
    // ==========================================
    
    /**
     * Hiển thị form đăng nhập.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Xử lý đăng nhập.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->only('email'));  //Laravel sẽ tự động điền lại giá trị Email mà người dùng đã nhập vào form trước đó
        }

        //Chuẩn Bị Thông Tin Xác Thực
        $credentials = $request->only('email', 'password');  // Tạo một mảng chỉ chứa hai trường email và password --> đối chiếu bên db
        $remember = $request->filled('remember');  // Kiểm tra xem người dùng có tích vào ô "Ghi nhớ tôi" trên form ko
                                                  // View hok hiển thị mặc định trả về "false"

                        //hàm cốt lõi của Laravel Authentication
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

             // ✅ KIỂM TRA: Nếu là admin → Dashboard, nếu không → Home
            $user = Auth::user(); // ✅ 1. Lấy user ra biến
            
            /** @var \App\Models\User $user */ // ✅ 2. Thêm PHPDoc

            if ($user->isAdmin()) { // ✅ 3. Dùng biến $user
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Chào mừng Admin! 👋');
            }
            
            return redirect()->intended('/')
                ->with('success', 'Đăng nhập thành công!');
        }

        return redirect()->back()
            ->withErrors(['email' => 'Email hoặc mật khẩu không chính xác'])
            ->withInput($request->only('email'));
    }

    // ==========================================
    // ĐĂNG XUẤT
    // ==========================================
    
    /**
     * Đăng xuất người dùng.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();      //Vô hiệu hóa Session Hiện tại  , invalidate() phá hủy toàn bộ nội dung của session trên server
        $request->session()->regenerateToken(); //Tạo lại Token CSRF mới cho phiên làm việc tiếp theo                                                  
        
        return redirect('/')
            ->with('success', 'Đã đăng xuất thành công!');
    }
}