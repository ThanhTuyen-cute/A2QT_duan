<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail; // Import Mail Class
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    /**
     * Hiển thị trang form liên hệ
     */
    public function showForm()
    {
        return view('contact'); // Trả về view: resources/views/contact.blade.php
    }

    /**
     * Xử lý dữ liệu form và gửi email
     */
    public function sendEmail(Request $request)
    {
        // 1. Validation
        $validator = Validator::make($request->all(), [
            'ho' => 'required|string|max:255',
            'ten' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phanhoi' => 'required|string',
        ], [
            'required' => 'Trường :attribute là bắt buộc.',
            'email' => 'Email không đúng định dạng.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Lỗi nhập liệu. Vui lòng kiểm tra lại các trường.'); // Thêm thông báo lỗi chung
        }

        // 2. Gửi mail
        try {
            // Lấy email người nhận từ .env
            $recipient = env('CONTACT_RECIPIENT_EMAIL');
            
            Mail::to($recipient)
                ->send(new ContactFormMail($request->all()));

            return back()->with('success', 'Thư liên hệ của bạn đã được gửi thành công! Chúng tôi sẽ phản hồi sớm nhất.');
            
        } catch (\Exception $e) {
            // Log lỗi để kiểm tra trong file storage/logs/laravel.log
            Log::error('Mail sending error: ' . $e->getMessage()); 
            
            return back()->withInput()->with('error', 'Có lỗi xảy ra khi gửi thư. Vui lòng kiểm tra lại thông tin hoặc thử lại sau.');
        }
    }
}