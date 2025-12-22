<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id'];

    /**
     * Relation: Wishlist thuộc về User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation: Wishlist thuộc về Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Scope: Lấy wishlist items kèm sản phẩm HIỂN THỊ (is_visible = true)
     * Logic: Tự động lọc sản phẩm bị ẩn/xóa
     */
    public function scopeWithVisibleProducts($query)
    {
        return $query->whereHas('product', function($q) {
            $q->where('is_visible', true);
        });
    }
}