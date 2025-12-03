<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class ForgotPasswordController extends Controller
{
    // ==========================================
    // BƯỚC 1: NHẬP EMAIL
    // ==========================================
    public function showLinkRequestForm()
    {
        return view('auth.passwords.reset', ['step' => 1]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email'], [
            'email.exists' => 'Email này chưa được đăng ký trong hệ thống.'
        ]);

        // Tạo OTP 6 số ngẫu nhiên
        $otp = rand(100000, 999999);
        $email = $request->email;

        // Lưu vào bảng password_reset_tokens (Laravel mặc định có bảng này)
        // Xóa token cũ nếu có
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => $otp, // Lưu tạm OTP vào cột token
            'created_at' => Carbon::now()
        ]);

        // Gửi Mail (Bạn có thể tạo Mailable class riêng để đẹp hơn)
        Mail::send([], [], function ($message) use ($email, $otp) {
            $message->to($email)
                ->subject('Mã xác thực đặt lại mật khẩu - A2QT')
                ->html("<h2>Mã OTP của bạn là: <b style='color:blue; font-size:24px;'>{$otp}</b></h2><p>Mã này có hiệu lực trong 15 phút.</p>");
        });

        // Lưu email vào session để dùng cho bước sau
        Session::put('reset_email', $email);

        return redirect()->route('password.verify')
            ->with('success', 'Mã OTP đã được gửi đến email của bạn!');
    }

    // ==========================================
    // BƯỚC 2: NHẬP OTP
    // ==========================================
    public function showOtpForm()
    {
        if (!Session::has('reset_email')) {
            return redirect()->route('password.request');
        }
        return view('auth.passwords.reset', ['step' => 2]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|numeric|digits:6']);
        $email = Session::get('reset_email');

        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('token', $request->otp)
            ->first();

        if (!$record) {
            return back()->withErrors(['otp' => 'Mã OTP không chính xác hoặc đã hết hạn.']);
        }

        // OTP đúng -> Cho phép qua bước 3 (Lưu trạng thái đã verify)
        Session::put('otp_verified', true);

        return redirect()->route('password.reset.form');
    }

    // ==========================================
    // BƯỚC 3: ĐẶT MẬT KHẨU MỚI
    // ==========================================
    public function showResetForm()
    {
        if (!Session::has('reset_email') || !Session::get('otp_verified')) {
            return redirect()->route('password.request');
        }
        return view('auth.passwords.reset', ['step' => 3]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ], [
            'password.confirmed' => 'Mật khẩu xác nhận không khớp.',
            'password.min' => 'Mật khẩu phải từ 8 ký tự.'
        ]);

        $email = Session::get('reset_email');
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Dọn dẹp DB và Session
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        Session::forget(['reset_email', 'otp_verified']);

        return redirect()->route('login')
            ->with('success', 'Đổi mật khẩu thành công! Vui lòng đăng nhập.');
    }
}