<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    /**
     * Lưu review mới
     */
    public function store(Request $request)
    {
        // Validate
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'product_id' => 'required|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:10|max:200',
            'images.*' => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
        ], [
            'rating.required' => 'Vui lòng chọn số sao đánh giá',
            'rating.min' => 'Đánh giá tối thiểu 1 sao',
            'rating.max' => 'Đánh giá tối đa 5 sao',
            'comment.required' => 'Vui lòng nhập nhận xét',
            'comment.min' => 'Nhận xét phải có ít nhất 10 ký tự',
            'comment.max' => 'Nhận xét không được vượt quá 200 ký tự',
            'images.*.image' => 'File phải là ảnh',
            'images.*.mimes' => 'Chỉ chấp nhận định dạng JPG, PNG',
            'images.*.max' => 'Mỗi ảnh tối đa 2MB',
        ]);

        // Kiểm tra đơn hàng
        $order = Order::where('id', $request->order_id)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng không hợp lệ hoặc chưa hoàn thành'
            ], 400);
        }

        // Kiểm tra đã review chưa
        $existingReview = Review::where('order_id', $request->order_id)
            ->where('product_id', $request->product_id)
            ->exists();

        if ($existingReview) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn đã đánh giá sản phẩm này rồi'
            ], 400);
        }

        // Upload ảnh
        $uploadedImages = [];
        
        if ($request->hasFile('images')) {
            $images = $request->file('images');
            
            if (count($images) > 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ được upload tối đa 3 ảnh'
                ], 400);
            }
            
            foreach ($images as $image) {
                $fileName = $this->uploadToSupabase($image);
                
                if ($fileName) {
                    $uploadedImages[] = $fileName;
                } else {
                    // Nếu upload thất bại, xóa các ảnh đã upload
                    foreach ($uploadedImages as $uploaded) {
                        $this->deleteFromSupabase($uploaded);
                    }
                    
                    return response()->json([
                        'success' => false,
                        'message' => 'Có lỗi khi upload ảnh, vui lòng thử lại'
                    ], 500);
                }
            }
        }

        // Lưu review
        try {
            Review::create([
                'order_id' => $request->order_id,
                'product_id' => $request->product_id,
                'user_id' => Auth::id(),
                'rating' => $request->rating,
                'comment' => $request->comment,
                'images' => $uploadedImages,
            ]);

            // ✅ CẬP NHẬT RATING VÀO BẢNG PRODUCTS
            $this->updateProductRating($request->product_id);

            return response()->json([
                'success' => true,
                'message' => 'Cảm ơn bạn đã đánh giá!'
            ]);
            
        } catch (\Exception $e) {
            // Xóa ảnh đã upload nếu lưu DB thất bại
            foreach ($uploadedImages as $uploaded) {
                $this->deleteFromSupabase($uploaded);
            }
            
            Log::error('Review store error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra, vui lòng thử lại'
            ], 500);
        }
    }

    /**
     * ✅ CẬP NHẬT RATING CHO PRODUCT
     */
    private function updateProductRating($productId)
    {
        try {
            $stats = Review::where('product_id', $productId)
                ->select(
                    DB::raw('AVG(rating) as avg_rating'),
                    DB::raw('COUNT(*) as total_reviews')
                )
                ->first();

            Product::where('id', $productId)->update([
                'rating' => round($stats->avg_rating, 1),
                'reviews_count' => $stats->total_reviews
            ]);

            Log::info("Updated product #{$productId} rating: {$stats->avg_rating} ({$stats->total_reviews} reviews)");
            
        } catch (\Exception $e) {
            Log::error('Update product rating error: ' . $e->getMessage());
        }
    }

    /**
     * Lấy reviews của sản phẩm
     */
    public function getByProduct($productId)
    {
        $reviews = Review::where('product_id', $productId)
            ->with('user:id,name')
            ->latest()
            ->paginate(10);

        // Thêm full URL cho images
        $reviews->getCollection()->transform(function ($review) {
            if ($review->images && count($review->images) > 0) {
                $review->image_urls = array_map(function ($fileName) {
                    return env('SUPABASE_REVIEW_BASE_URL') . '/' . $fileName;
                }, $review->images);
            } else {
                $review->image_urls = [];
            }
            return $review;
        });

        return response()->json($reviews);
    }

    /**
     * Upload ảnh lên Supabase Storage
     */
    private function uploadToSupabase($file)
    {
        try {
            $supabaseUrl = env('SUPABASE_URL');
            $supabaseKey = env('SUPABASE_KEY');
            $bucketName = env('SUPABASE_REVIEW_BUCKET', 'review-images');
            
            $fileName = 'review_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $uploadUrl = "{$supabaseUrl}/storage/v1/object/{$bucketName}/{$fileName}";
            
            Log::info('=== UPLOAD REVIEW IMAGE ===');
            Log::info('Upload URL: ' . $uploadUrl);
            Log::info('File Name: ' . $fileName);
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $supabaseKey,
                'Content-Type' => $file->getMimeType(),
                'x-upsert' => 'false',
            ])->withBody(
                file_get_contents($file->getRealPath()),
                $file->getMimeType()
            )->post($uploadUrl);

            Log::info('Response Status: ' . $response->status());

            if ($response->successful()) {
                Log::info('✅ Upload SUCCESS: ' . $fileName);
                return $fileName;
            }
            
            Log::error('❌ Upload FAILED: ' . $response->body());
            return null;
            
        } catch (\Exception $e) {
            Log::error('❌ Upload EXCEPTION: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Xóa ảnh khỏi Supabase Storage
     */
    private function deleteFromSupabase($fileName)
    {
        try {
            $supabaseUrl = env('SUPABASE_URL');
            $supabaseKey = env('SUPABASE_KEY');
            $bucketName = env('SUPABASE_REVIEW_BUCKET', 'review-images');
            
            Http::withHeaders([
                'Authorization' => 'Bearer ' . $supabaseKey,
            ])->delete("{$supabaseUrl}/storage/v1/object/{$bucketName}/{$fileName}");
            
            Log::info('Deleted image from Supabase: ' . $fileName);
            
        } catch (\Exception $e) {
            Log::error('Delete from Supabase error: ' . $e->getMessage());
        }
    }
}