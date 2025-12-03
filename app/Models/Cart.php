<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'color',
        'size',
        'quantity'
    ];

    // Quan hệ với Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Quan hệ với User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Tính tổng tiền của item này
    public function getTotalPriceAttribute()
    {
        $price = $this->product->sale_price ?? $this->product->price;
        return $price * $this->quantity;
    }
}