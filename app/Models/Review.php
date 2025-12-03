<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'user_id',
        'rating',
        'comment',
        'images'
    ];

    /**
     * Auto parse JSON column images thành array
     */
    protected $casts = [
        'images' => 'array'
    ];

    /**
     * Quan hệ với User (người đánh giá)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Quan hệ với Product (sản phẩm được đánh giá)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Quan hệ với Order (đơn hàng)
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}