<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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

    // ✅ THAY ĐỔI DUY NHẤT: Thêm eager loading
    $query = Order::with(['orderItems' => function($q) {
        $q->with('product:id,name,images');
    }])->latest();
    
    if ($filterStatus !== 'all') {
        $query->where('status', $filterStatus);
    }
    
    $orders = $query->paginate(20); // ← GIỮ DÒNG NÀY!

    return view('admin.dashboard', compact('stats', 'orders', 'filterStatus'));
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
 * ✅ XÁC NHẬN ĐƠN HÀNG (pending → processing)
 */
public function confirmOrder(Request $request, $id)
{
    DB::beginTransaction();
    
    try {
        $order = Order::with('orderItems.product')->findOrFail($id);
        
        // 1. Kiểm tra trạng thái
        if ($order->status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ có thể xác nhận đơn hàng đang chờ xử lý'
            ], 400);
        }
        
        // 2. ✅ LOCK SẢN PHẨM TRƯỚC KHI KIỂM TRA
        $productIds = $order->orderItems->pluck('product_id')->unique()->toArray();
        $products = \App\Models\Product::whereIn('id', $productIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('id');
        
        // 3. ✅ KIỂM TRA TỒN KHO với dữ liệu đã lock
        foreach ($order->orderItems as $item) {
            $product = $products->get($item->product_id);
            
            if ($product && $product->track_inventory) {
                $currentStock = $product->getStock($item->color, $item->size);
                
                if ($currentStock < $item->quantity) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'message' => "Sản phẩm '{$product->name}' (Màu: {$item->color}, Size: {$item->size}) chỉ còn {$currentStock} sản phẩm, không đủ để xác nhận đơn"
                    ], 400);
                }
            }
        }
        
        // 4. Cập nhật trạng thái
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
        Log::error('Confirm order error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * 📦 ✅ CHUYỂN SANG ĐANG GIAO HÀNG (processing → shipping)
     * ✨ THÊM VALIDATION TỒN KHO
     */
    public function markAsShipping(Request $request, $id)
{
    DB::beginTransaction();
    
    try {
        $order = Order::findOrFail($id); // ← Không cần load orderItems nữa
        
        // Kiểm tra trạng thái
        if ($order->status !== 'processing') {
            return response()->json([
                'success' => false,
                'message' => 'Chỉ có thể chuyển sang giao hàng khi đơn đang xử lý'
            ], 400);
        }
        
        // ✅ CHỈ CẬP NHẬT TRẠNG THÁI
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
        Log::error('Mark as shipping error: ' . $e->getMessage());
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
            Log::error('Complete order error: ' . $e->getMessage());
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
            Log::error('Cancel order error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }
}