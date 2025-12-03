<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Exception;

class GoogleAuthController extends Controller
{
    private $clientId;
    private $clientSecret;
    private $redirectUri;

    public function __construct()
    {
        // Lấy config từ .env
        $this->clientId = env('GOOGLE_CLIENT_ID');
        $this->clientSecret = env('GOOGLE_CLIENT_SECRET');
        $this->redirectUri = env('GOOGLE_REDIRECT_URI', url('/auth/google/callback'));
    }

    /**
     * Redirect đến Google OAuth
     */
    public function redirectToGoogle()  // tạo ra URL để chuyển hướng người dùng đến trang xin cấp quyền của Google
    {
        $params = [
            'client_id' => $this->clientId,         // ID app từ Google Cloud
            'redirect_uri' => $this->redirectUri,   // URL callback
            'response_type' => 'code',              // Yêu cầu trả về mã code (chứ không phải token luôn)
            'scope' => 'openid email profile',      // Xin quyền lấy email + profile

        ];  //Kết quả: User thấy popup Google hỏi "Cho phép app A2QT truy cập email không?"

        $url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
        
        return redirect($url);
    }

    /**
     * Xử lý callback từ Google
     */
    public function handleGoogleCallback(Request $request)
    {
        // 1. Kiểm tra có code từ Google không
        if (!$request->has('code')) {
            return redirect()->route('login')
                ->with('error', 'Đăng nhập Google thất bại. Vui lòng thử lại!');
        }

        try {
            // 2. Lấy Access Token từ Google
            $tokenData = $this->getAccessToken($request->code);
            
            if (!isset($tokenData['access_token'])) {
                throw new Exception('Không lấy được access token từ Google');
            }

            // 3. Lấy thông tin User từ Google
            $googleUser = $this->getUserInfo($tokenData['access_token']);

            // 4. Tìm hoặc tạo user trong database
            $user = $this->findOrCreateUser($googleUser);

            // 5. Đăng nhập user
            Auth::login($user);

            return redirect('/')
                ->with('success', 'Đăng nhập bằng Google thành công!');

        } catch (Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Lấy Access Token từ Google
     */
    private function getAccessToken($code)
    {
        $url = 'https://oauth2.googleapis.com/token';
        
        $data = [
            'code' => $code,                          // Mã code Google vừa gửi
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,  // Mật khẩu app (Google cấp)
            'redirect_uri' => $this->redirectUri,
            'grant_type' => 'authorization_code',
        ];

         // Gửi request POST đến Google  //Sử dụng thư viện cURL của PHP để thực hiện yêu cầu POST này
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/x-www-form-urlencoded',
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);
    }

    /**
     * Lấy thông tin User từ Google
     */
                                //Dùng Access Token (chìa khóa) vừa lấy được để gọi API của Google
    private function getUserInfo($accessToken)
    {
        $url = 'https://www.googleapis.com/oauth2/v2/userinfo';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $accessToken,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true);  //Google trả về một đối tượng JSON chứa thông tin chi tiết về người dùng
    }                                         //(id, Google, tên, mail)

    /**
     * Tìm hoặc tạo User trong database
     */
    private function findOrCreateUser($googleUser)
    {
        // Tìm user theo email
        $user = User::where('email', $googleUser['email'])->first();

        // LẤY AVATAR TỪ GOOGLE
        // Lấy link ảnh (picture), nếu Google không trả về thì để là null
        $avatarUrl = $googleUser['picture'] ?? null;

        if ($user) {
            // User đã tồn tại → Cập nhật google_id và avatar
            $user->update([
                'google_id' => $googleUser['id'],
                'avatar' => $avatarUrl // <-- Cập nhật avatar
            ]);
            return $user;
        }

        // User chưa tồn tại → Tạo mới
        return User::create([
            'name' => $googleUser['name'],
            'email' => $googleUser['email'],
            'google_id' => $googleUser['id'],
            'avatar' => $avatarUrl, // <--  LƯU MỚI
            'password' => Hash::make(Str::random(32)), // Random password
            'email_verified_at' => now(), // Google đã verify rồi
        ]);
    }
}