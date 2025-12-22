<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Hiển thị danh sách yêu thích
     */
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
            ->withVisibleProducts() // Chỉ lấy sản phẩm còn hiển thị
            ->with('product')
            ->latest()
            ->get();

        return view('wishlist', compact('wishlists'));
    }

    /**
     * Toggle (Thêm/Xóa) sản phẩm khỏi wishlist
     */
    public function toggle(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $userId = Auth::id();
        $productId = $request->product_id;

        // Kiểm tra đã tồn tại chưa
        $wishlist = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($wishlist) {
            // Đã có → Xóa
            $wishlist->delete();
            return response()->json([
                'success' => true,
                'action' => 'removed',
                'message' => 'Đã xóa khỏi danh sách yêu thích'
            ]);
        } else {
            // Chưa có → Thêm
            Wishlist::create([
                'user_id' => $userId,
                'product_id' => $productId
            ]);
            return response()->json([
                'success' => true,
                'action' => 'added',
                'message' => 'Đã thêm vào danh sách yêu thích'
            ]);
        }
    }

    /**
     * Xóa sản phẩm khỏi wishlist
     */
    public function remove($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$wishlist) {
            return redirect()->route('wishlist.index')
                ->with('error', 'Không tìm thấy sản phẩm trong danh sách yêu thích');
        }

        $wishlist->delete();

        return redirect()->route('wishlist.index')
            ->with('success', 'Đã xóa sản phẩm khỏi danh sách yêu thích');
    }

    /**
     * API: Lấy danh sách product_ids trong wishlist của user
     * (Dùng để đánh dấu trái tim đỏ khi load trang)
     */
    public function getWishlistIds()
    {
        if (!Auth::check()) {
            return response()->json([]);
        }

        $ids = Wishlist::where('user_id', Auth::id())
            ->pluck('product_id')
            ->toArray();

        return response()->json($ids);
    }
}