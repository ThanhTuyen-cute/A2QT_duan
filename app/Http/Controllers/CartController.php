<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use App\Helpers\ProductHelper;

class CartController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để xem giỏ hàng');
        }

        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get();

        // 1: Xóa các item có product bị xóa (null)
        $deletedProducts = $cartItems->filter(fn($item) => $item->product === null);
        
        if ($deletedProducts->isNotEmpty()) {
            Cart::whereIn('id', $deletedProducts->pluck('id'))->delete();
            session()->flash('warning', 'Một số sản phẩm không còn tồn tại và đã được xóa khỏi giỏ.');
        }

        // 2: Lọc lại chỉ giữ các item có product
        $cartItems = $cartItems->filter(fn($item) => $item->product !== null);

        // 3: Auto-clean - Thu thập thông báo trước khi xóa/giảm
        $notifications = [];
        $itemsToDelete = [];
        $itemsToUpdate = [];

        foreach ($cartItems as $item) {
            // Đã chắc chắn $item->product !== null ở đây
            if ($item->product->track_inventory) {

                // GỌI "BỘ NÃO" PRODUCT.PHP ĐỂ LẤY KHO CỦA TỪNG MÓN
                $stock = $item->product->getStock($item->color, $item->size);
                
                // VẤN ĐỀ 1: HẾT SẠCH HÀNG
                if ($stock === 0) {
                    $itemsToDelete[] = $item->id;
                    $notifications[] = [
                        'type' => 'error',
                        'message' => "Sản phẩm '{$item->product->name}' (Màu: {$item->color}, Size: {$item->size}) đã hết hàng và đã được xóa khỏi giỏ."
                    ];

                // VẤN ĐỀ 2: KHO ÍT HƠN SỐ LƯỢNG TRONG GIỎ
                } elseif ($item->quantity > $stock) {
                    // Chuẩn bị cập nhật (giảm) số lượng
                    $itemsToUpdate[$item->id] = [
                        'old_qty' => $item->quantity,
                        'new_qty' => $stock
                    ];
                    $notifications[] = [
                        'type' => 'warning',
                        'message' => "Sản phẩm '{$item->product->name}' (Màu: {$item->color}, Size: {$item->size}) chỉ còn {$stock} sản phẩm. Số lượng trong giỏ đã được điều chỉnh từ {$item->quantity} xuống {$stock}."
                    ];
                }
            }
        }

        // 4: Thực hiện xóa/cập nhật
        if (!empty($itemsToDelete)) {
            Cart::whereIn('id', $itemsToDelete)->delete(); // XÓA SP HẾT HÀNG
        }
        
        foreach ($itemsToUpdate as $id => $data) {
            Cart::find($id)->update(['quantity' => $data['new_qty']]); // CẬP NHẬT LẠI SỐ LƯỢNG
        }

        // 5: Hiển thị thông báo (chỉ hiển thị 1 lần đầu tiên)
        if (!empty($notifications)) {
            // Nhóm theo loại
            $errors = collect($notifications)->where('type', 'error')->pluck('message')->toArray();
            $warnings = collect($notifications)->where('type', 'warning')->pluck('message')->toArray();
            
            if (!empty($errors)) {
                session()->flash('error', implode('<br>', $errors));
            }
            if (!empty($warnings)) {
                session()->flash('warning', implode('<br>', $warnings));
            }
        }

        // 6: Reload sau khi clean
        $cartItems = Cart::where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->filter(fn($item) => $item->product !== null); // Lọc lại lần cuối
            
        $total = $cartItems->sum('total_price');

        return view('cart.cart_page', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        // Check login, validate...
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng',
                'redirect' => route('login')
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color' => 'required|string',
            'size' => 'required|string',
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($request->product_id);

        // KIỂM TRA TỒN KHO
        if ($product->track_inventory) {

            // GỌI "BỘ NÃO" PRODUCT.PHP ĐỂ LẤY KHO
            $stock = $product->getStock($request->color, $request->size);
            
            if ($stock === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sản phẩm này đã hết hàng'
                ], 400);
            }
            
            // Kiểm tra số lượng trong giỏ hiện tại
            $cartItem = Cart::where([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'color' => $request->color,
                'size' => $request->size
            ])->first();
            
            $currentQty = $cartItem ? $cartItem->quantity : 0;
            $totalQty = $currentQty + $request->quantity;
            
            // Nếu tổng số lượng (muốn thêm + đã có) > kho
            if ($totalQty > $stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Chỉ còn {$stock} sản phẩm. Bạn đã có {$currentQty} trong giỏ."
                ], 400);
            }
        }

            // Thêm vào giỏ
            $cartItem = Cart::where([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'color' => $request->color,
                'size' => $request->size
            ])->first();

            if ($cartItem) {
                $cartItem->quantity += $request->quantity;
                // Nếu qua được hết, mới cho thêm vào giỏ
                $cartItem->save();
            } else {
                $cartItem = Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'color' => $request->color,
                    'size' => $request->size,
                    'quantity' => $request->quantity
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Đã thêm sản phẩm vào giỏ hàng',
                'cartCount' => Cart::where('user_id', Auth::id())->sum('quantity')
            ]);
        }

    public function update(Request $request, $id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->with('product')
            ->firstOrFail();

        // Kiểm tra product có tồn tại không
        if (!$cartItem->product) {
            $cartItem->delete();
            return response()->json([
                'success' => false,
                'message' => 'Sản phẩm không còn tồn tại'
            ], 404);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // KIỂM TRA TỒN KHO
        if ($cartItem->product->track_inventory) {
            $stock = $cartItem->product->getStock($cartItem->color, $cartItem->size);
            
            if ($request->quantity > $stock) {
                return response()->json([
                    'success' => false,
                    'message' => "Chỉ còn {$stock} sản phẩm trong kho"
                ], 400);
            }
        }

        $cartItem->quantity = $request->quantity;
        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật số lượng',
            'itemTotal' => $cartItem->total_price,
            'cartTotal' => Cart::where('user_id', Auth::id())
                ->with('product')
                ->get()
                ->sum('total_price'),
            'cartCount' => Cart::where('user_id', Auth::id())->sum('quantity')
        ]);
    }

    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cartItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa sản phẩm khỏi giỏ hàng',
            'cartCount' => Cart::where('user_id', Auth::id())->sum('quantity'),
            'cartTotal' => Cart::where('user_id', Auth::id())
                ->with('product')
                ->get()
                ->sum('total_price')
        ]);
    }

    public function count()
    {
        if (!Auth::check()) {
            return response()->json(['count' => 0]);
        }

        $count = Cart::where('user_id', Auth::id())->sum('quantity');
        
        return response()->json(['count' => $count]);
    }
}