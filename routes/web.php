<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController; 
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;

Route::get('/', function () {
    return view('home');
})->name('home');

// ==========================================
// AUTHENTICATION ROUTES
// ==========================================

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// ==========================================
// QUÊN MẬT KHẨU (Custom OTP Flow)
// ==========================================
Route::group(['middleware' => 'guest'], function () {
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password/send', [ForgotPasswordController::class, 'sendOtp'])->name('password.email');
    Route::get('/forgot-password/verify', [ForgotPasswordController::class, 'showOtpForm'])->name('password.verify');
    Route::post('/forgot-password/verify', [ForgotPasswordController::class, 'verifyOtp'])->name('password.verify.post');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
});

// ==========================================
// ADMIN ROUTES
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminOrderController::class, 'dashboard'])->name('dashboard');
    
    // Quản lý đơn hàng
    Route::get('/orders/{id}', [AdminOrderController::class, 'orderDetail'])->name('orders.detail');
    Route::post('/orders/{id}/confirm', [AdminOrderController::class, 'confirmOrder'])->name('orders.confirm');
    Route::post('/orders/{id}/shipping', [AdminOrderController::class, 'markAsShipping'])->name('orders.shipping');
    Route::post('/orders/{id}/complete', [AdminOrderController::class, 'completeOrder'])->name('orders.complete');
    Route::post('/orders/{id}/cancel', [AdminOrderController::class, 'cancelOrder'])->name('orders.cancel');

    // Quản lý sản phẩm
    Route::prefix('products')->name('products.')->group(function () {
        Route::get('/manage', [AdminProductController::class, 'manage'])->name('manage');
        Route::get('/create', [AdminProductController::class, 'create'])->name('create');
        Route::post('/store', [AdminProductController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminProductController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminProductController::class, 'update'])->name('update');
        Route::post('/{id}/update-stock', [AdminProductController::class, 'updateStock'])->name('updateStock');
        Route::post('/{id}/toggle-visibility', [AdminProductController::class, 'toggleVisibility'])->name('toggle-visibility');
        
        // ❌ ĐÃ XÓA: Route delete sản phẩm
        // Route::delete('/{id}/delete', [AdminProductController::class, 'destroy'])->name('destroy');
    });
});

// ==========================================
// PRODUCT ROUTES
// ==========================================

Route::get('/product/{slug}', [ProductController::class, 'show'])
    ->where('slug', '[0-9]+-[A-Za-z0-9-]+')
    ->name('product.detail');

Route::get('/products/sale', [ProductController::class, 'sales'])->name('products.sales');
Route::get('/products/new-arrival', [ProductController::class, 'newArrivals'])->name('products.new-arrivals');

Route::get('/products/{category}/{type}', [ProductController::class, 'byCategoryType'])
    ->where([
        'category' => 'nam|nu|phu-kien',
        'type' => 'ao|ao-khoac-giay|quan|quan-vay|trang-suc-dong-ho|tui-that-lung|mu-kinh'
    ])
    ->name('products.main-category');

Route::get('/categories/{category}', [ProductController::class, 'byCategory'])
    ->where('category', 'nam|nu|phu-kien')
    ->name('products.all-category');

Route::get('/products/{category}/{subcategory}', [ProductController::class, 'bySubcategory'])
    ->where('category', 'nam|nu|phu-kien')
    ->name('products.subcategory');

Route::get('/api/products/search', [ProductController::class, 'liveSearch'])->name('api.products.search');
Route::get('/products/search', [ProductController::class, 'search'])->name('products.search');

// ==========================================
// CART & CHECKOUT
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{id}', [CartController::class, 'remove'])->name('cart.remove');
    
    // Orders
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
    
    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/process', [CheckoutController::class, 'processOrder'])->name('checkout.process');

    // Review
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::delete('/wishlist/{id}', [WishlistController::class, 'remove'])->name('wishlist.remove');
});

Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/reviews/product/{productId}', [ReviewController::class, 'getByProduct'])->name('reviews.byProduct');
Route::get('/api/wishlist/ids', [WishlistController::class, 'getWishlistIds'])->name('api.wishlist.ids');

// ==========================================
// TRANG LIÊN HỆ & GIỚI THIỆU
// ==========================================

Route::get('/lien-he', [ContactController::class, 'showForm'])->name('contact.show');
Route::post('/lien-he', [ContactController::class, 'sendEmail'])->name('contact.send');

Route::get('about', function () {
    return view('about');
})->name('about');

// ==========================================
// POLICY ROUTES
// ==========================================

Route::get('policy/terms-of-use', function () {
    return view('policy.terms-of-use');
})->name('policy.terms-of-use');

Route::get('policy/terms-of-sale', function () {
    return view('policy.terms-of-sale');
})->name('policy.terms-of-sale');

Route::get('policy/privacy', function () {
    return view('policy.privacy');
})->name('policy.privacy');

Route::get('support', function () {
    return view('policy.support');
})->name('support.show');