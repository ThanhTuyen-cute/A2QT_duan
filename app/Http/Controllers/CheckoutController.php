<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;



class CheckoutController extends Controller
{
    /**
     * Hiển thị trang checkout
     */
    public function index()
    {
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->filter(fn($item) => $item->product !== null); // Lọc bỏ sản phẩm đã xóa

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng trống');
        }

        // Kiểm tra tồn kho trước khi vào trang checkout
        $hasStockIssue = false;
        
        foreach ($cartItems as $item) {
            if (!$item->product) {
                $item->delete();
                $hasStockIssue = true;
                continue;
            }
            
            if ($item->product->track_inventory) {
                $stock = $item->product->getStock($item->color, $item->size);
                
                if ($stock === 0) {
                    $item->delete();
                    $hasStockIssue = true;
                    session()->flash('error', "Sản phẩm '{$item->product->name}' đã hết hàng");
                } elseif ($item->quantity > $stock) {
                    $item->update(['quantity' => $stock]);
                    $hasStockIssue = true;
                    session()->flash('warning', "Số lượng sản phẩm '{$item->product->name}' đã được điều chỉnh");
                }
            }
        }
        
        // Nếu có vấn đề về kho, redirect về trang giỏ hàng
        if ($hasStockIssue) {
            return redirect()->route('cart.index');
        }

        // Reload cartItems sau khi kiểm tra
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->filter(fn($item) => $item->product !== null);
            
        $total = $cartItems->sum('total_price');
        $user = Auth::user();

        return view('cart.checkout_page', compact('cartItems', 'total', 'user'));
    }

    /**
     * Xử lý đặt hàng
     */
    public function processOrder(Request $request)
    {
        // VALIDATION BACKEND ĐẦY ĐỦ
        $request->validate([
            'customer_name' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ỹ\s]{3,100}$/',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|regex:/^0[35789][0-9]{8}$/',
            'customer_address' => 'required|string|min:10|max:500',
            'payment_method' => 'required|in:cod'
        ], [
            // Custom error messages
            'customer_name.required' => 'Vui lòng nhập họ tên',
            'customer_name.regex' => 'Họ tên chỉ được chứa chữ cái và khoảng trắng (3-100 ký tự)',
            'customer_email.required' => 'Vui lòng nhập email',
            'customer_email.email' => 'Email không đúng định dạng',
            'customer_phone.required' => 'Vui lòng nhập số điện thoại',
            'customer_phone.regex' => 'Số điện thoại phải là 10 số và bắt đầu bằng 03, 05, 07, 08, 09',
            'customer_address.required' => 'Vui lòng nhập địa chỉ giao hàng',
            'customer_address.min' => 'Địa chỉ phải có ít nhất 10 ký tự',
        ]);

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->filter(fn($item) => $item->product !== null); // Lọc bỏ sản phẩm đã xóa

        if ($cartItems->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Giỏ hàng trống'
            ], 400);
        }

        DB::beginTransaction();
        
        try {
            // 1: LOCK CÁC SẢN PHẨM (Chống 2 người cùng mua 1 món cuối)
            $productIds = $cartItems->pluck('product_id')->unique()->toArray();
            
            $products = \App\Models\Product::whereIn('id', $productIds)
                ->lockForUpdate() // QUAN TRỌNG: Khóa hàng này lại
                ->get()
                ->keyBy('id');
            
            $errors = [];

            // 2: KIỂM TRA TỒN KHO LẦN CUỐI (với dữ liệu đã lock)
            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);
                
                // Kiểm tra product có tồn tại
                if (!$product) {
                    $errors[] = "Sản phẩm không còn tồn tại";
                    continue;
                }
                
                // Nếu không track inventory thì bỏ qua
                if (!$product->track_inventory) {
                    continue;
                }

                //  GỌI "BỘ NÃO" PRODUCT.PHP ĐỂ LẤY KHO
                $stock = $product->getStock($item->color, $item->size);
                
                if ($stock === 0) {
                    $errors[] = "'{$product->name}' (Màu: {$item->color}, Size: {$item->size}) đã hết hàng";
                } elseif ($item->quantity > $stock) {
                    $errors[] = "'{$product->name}' (Màu: {$item->color}, Size: {$item->size}) chỉ còn {$stock} sản phẩm";
                }
            }
            
            // Nếu có lỗi (hàng hết đột ngột) -> ném Exception
            if (!empty($errors)) {
                throw new \Exception(implode('. ', $errors));
            }
 
            // 3: TẠO ĐƠN HÀNG (Lưu vào bảng orders)
            $orderNumber = 'CUTE-' . strtoupper(uniqid());

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'payment_method' => 'cod',
                'total_amount' => $cartItems->sum('total_price'),
                'status' => 'pending'
            ]);

            // 4: TẠO ORDER ITEMS VÀ TRỪ TỒN KHO
            foreach ($cartItems as $item) {
                $product = $products->get($item->product_id);
                
                OrderItem::create([  // Tạo chi tiết đơn hàng
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $product->name,
                    'color' => $item->color,
                    'size' => $item->size,
                    'quantity' => $item->quantity,
                    'price' => $product->sale_price ?? $product->price,
                    'total' => $item->total_price
                ]);

                // TRỪ TỒN KHO
                if ($product->track_inventory) {
                    // GỌI "BỘ NÃO" PRODUCT.PHP ĐỂ TRỪ KHO
                    $success = $product->decreaseStock(
                        $item->color, 
                        $item->size, 
                        $item->quantity
                    );
                    
                    if (!$success) {
                        throw new \Exception("Lỗi khi trừ tồn kho cho '{$product->name}'");
                    }
                }
            }

            // 5: XÓA GIỎ HÀNG
            Cart::where('user_id', Auth::id())->delete();

            DB::commit(); //  OK, MỌI THỨ XONG XUÔI -> LƯU VĨNH VIỄN

            return response()->json([
                'success' => true,
                'message' => 'Đặt hàng thành công!',
                'order_number' => $orderNumber
            ]);

        } catch (\Exception $e) {
            DB::rollBack();  // CÓ LỖI? HỦY HẾT! (Kho không bị trừ, đơn hàng không tạo)
            
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}