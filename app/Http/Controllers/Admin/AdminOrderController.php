<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminOrderController extends Controller
{
    /**
     * Dashboard - Hiển thị thống kê và danh sách đơn hàng
     */
    public function dashboard(Request $request)
    {
        $filterStatus = $request->get('status', 'all');
        
        // Thống kê
        $stats = [
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'shipping' => Order::where('status', 'shipping')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'total_revenue' => Order::where('status', 'completed')->sum('total_amount'),
        ];

        // Danh sách đơn hàng
        $query = Order::with('orderItems.product')->latest();
        
        if ($filterStatus !== 'all') {
            $query->where('status', $filterStatus);
        }
        
        $orders = $query->paginate(20);
        $totalOrders = Order::count();

        // 3. THÊM MỚI: Lấy Config Menu để truyền sang View cho Modal Thêm SP
        $menuConfig = config('menu');

        return view('admin.dashboard', compact('stats', 'orders', 'filterStatus', 'totalOrders'));
    }

    /**
     * Chi tiết đơn hàng
     */
    public function orderDetail($id)
    {
        $order = Order::with('orderItems.product')->findOrFail($id);
        return view('admin.order_detail', compact('order'));
    }

    /**
     * ✅ XÁC NHẬN ĐỢN HÀNG (pending → processing)
     */
    public function confirmOrder(Request $request, $id)
    {
        DB::beginTransaction();
        
        try {
            $order = Order::findOrFail($id);
            
            // Kiểm tra trạng thái
            if ($order->status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể xác nhận đơn hàng đang chờ xử lý'
                ], 400);
            }
            
            // Cập nhật trạng thái
            $order->update([
                'status' => 'processing',
                'confirmed_at' => now(),
                'processing_at' => now(),
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã xác nhận đơn hàng thành công'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * 📦 CHUYỂN SANG ĐANG GIAO HÀNG (processing → shipping)
     */
    public function markAsShipping(Request $request, $id)
    {
        DB::beginTransaction();
        
        try {
            $order = Order::findOrFail($id);
            
            if ($order->status !== 'processing') {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể chuyển sang giao hàng khi đơn đang xử lý'
                ], 400);
            }
            
            $order->update([
                'status' => 'shipping',
                'shipped_at' => now(),
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã chuyển đơn hàng sang trạng thái giao hàng'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ✅ HOÀN THÀNH ĐƠN HÀNG (shipping → completed)
     */
    public function completeOrder(Request $request, $id)
    {
        DB::beginTransaction();
        
        try {
            $order = Order::findOrFail($id);
            
            if ($order->status !== 'shipping') {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể hoàn thành đơn hàng đang giao'
                ], 400);
            }
            
            $order->update([
                'status' => 'completed',
                'completed_at' => now(),
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã hoàn thành đơn hàng'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * ❌ HỦY ĐƠN HÀNG (pending/processing → cancelled) + HOÀN KHO
     */
    public function cancelOrder(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|min:10|max:500'
        ], [
            'reason.required' => 'Vui lòng nhập lý do hủy đơn',
            'reason.min' => 'Lý do phải có ít nhất 10 ký tự',
        ]);

        DB::beginTransaction();
        
        try {
            $order = Order::with('orderItems.product')->findOrFail($id);
            
            // Chỉ cho phép hủy ở trạng thái pending hoặc processing
            if (!in_array($order->status, ['pending', 'processing'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không thể hủy đơn hàng đang giao hoặc đã hoàn thành'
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
                'admin_note' => $request->reason,
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Đã hủy đơn hàng và hoàn kho thành công'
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