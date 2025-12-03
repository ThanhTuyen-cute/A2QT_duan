<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Hiển thị danh sách đơn hàng
     */
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('orderItems.product')
            ->latest()
            ->get();

        return view('cart.layout_order', compact('orders'));
    }

    /**
     * Hiển thị chi tiết đơn hàng
     */
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())
            ->with('orderItems.product')
            ->findOrFail($id);

        return view('cart.layout_detail_order', compact('order'));
    }

    /**
     * ❌ HỦY ĐƠN HÀNG - CHỈ CHO PHÉP KHI STATUS = PENDING
     */
    public function cancel($id)
    {
        DB::beginTransaction();

        try {
            $order = Order::where('user_id', Auth::id())
                ->with('orderItems.product')
                ->findOrFail($id);

            // ⚠️ CHỈ CHO PHÉP HỦY KHI ĐANG CHỜ XÁC NHẬN
            if ($order->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể hủy đơn hàng đã được xác nhận hoặc đang giao'
                ], 400);
            }

            // HOÀN KHO
            foreach ($order->orderItems as $item) {
                if ($item->product && $item->product->track_inventory) {
                    $success = $item->product->increaseStock(
                        $item->color, 
                        $item->size, 
                        $item->quantity
                    );

                    if (!$success) {
                        throw new \Exception("Lỗi khi hoàn kho cho '{$item->product->name}'");
                    }
                }
            }

            // Cập nhật trạng thái
            $order->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Đã hủy đơn hàng thành công'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
}