<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Services\CategoryService;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'name', 'slug', 'description','long_description', 'price', 'sale_price',
        'is_sale', 'is_new_arrival', 'images', 'category_slug',
        'subcategory_slug', 'colors', 'sizes', 'tags',
        'track_inventory', 'inventory', 'is_visible',
    ];

    protected $casts = [
        'is_sale' => 'boolean',
        'is_new_arrival' => 'boolean',
        'track_inventory' => 'boolean',
        'is_visible' => 'boolean',

        'images' => 'array',
        'colors' => 'array',
        'sizes' => 'array',
        'tags' => 'array',
        'inventory' => 'array',
    ];

    // ========== SCOPES ==========
    
    public function hasTag(string $tag): bool
    {
        return $this->tags && in_array($tag, $this->tags);
    }

    public function scopeWithTag(Builder $query, string $tag): Builder
    {
        return $query->whereJsonContains('tags', $tag);
    }

    public function scopeSale(Builder $query): Builder
    {
        return $query->where('is_sale', true);
    }

    public function scopeNewArrival(Builder $query): Builder
    {
        return $query->where('is_new_arrival', true);
    }

    public function scopeByCategory(Builder $query, string $category): Builder
    {
        return $query->where('category_slug', \Illuminate\Support\Str::slug($category));
    }

    public function scopeByCategoryType(Builder $query, string $type): Builder
    {
        $service = app(CategoryService::class);
        $subcategories = $service->getSubcategorySlugsByType($type);

        if (empty($subcategories)) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereIn('subcategory_slug', $subcategories);
    }

    public function scopeBySubcategory(Builder $query, string $subcategory): Builder
    {
        return $query->where('subcategory_slug', \Illuminate\Support\Str::slug($subcategory));
    }

    // ========== ACCESSORS ==========
    
    public function getImageUrlAttribute(): ?string
    {
        return data_get($this->images, '0', null);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if (!$this->sale_price || !$this->price) {
            return null;
        }

        return round((($this->price - $this->sale_price) / $this->price) * 100);
    }

    // ========== HELPER TỒN KHO ==========

    /**
     * Helper: Tạo key tồn kho: color-size (logic nối chuỗi)
     */
    private function getInventoryKey(?string $color, ?string $size): string
    {
        return "{$color}-{$size}"; 
    }

    /**
     * Hàm ĐỌC/KIỂM TRA Kho
     * Lấy tồn kho hiện tại theo color và size
     */
    public function getStock(?string $color, ?string $size): int
    {
        if (!$this->track_inventory) {
            return 99999; // Giả định có hàng nếu không track inventory (ko cần qlý kho)
        }

        $key = $this->getInventoryKey($color, $size); // nhận color và size và trả về một chuỗi kết hợp _ ví dụ: truyền ('Đen', 'M') sẽ trả về 'Đen-M'
        
        // Trả về số lượng hoặc 0 nếu key không tồn tại
        return $this->inventory[$key] ?? 0;
                    //$inventory['Đen-M'] | if 'Đen-M' tồn tại trong mảng sẽ trả về số lượng (ví dụ: 15)
                                                    //còn ko trả về null (0)
    }

    /**
     * Trừ tồn kho sản phẩm (Lúc đặt hàng thành công)
     */
    public function decreaseStock(?string $color, ?string $size, int $quantity): bool
    {
        if (!$this->track_inventory) { // nếu ko qlý kho --> thoát khỏi hàm trả về True
            return true;               // còn có qlý kho --> False --> chạy xuống hàm dưới
        }

        $key = $this->getInventoryKey($color, $size); // dùng helper nội bộ để tạo key chuẩn hóa
        $inventory = $this->inventory ?? [];  // Toán tử ?? [] (Null Coalescing)
        
        //Kiểm tra nghiệp vụ (Quan trọng nhất)  | bước kiểm tra an toàn cuối cùng (sau khi CheckoutController đã kiểm tra một lần)
        if (!isset($inventory[$key]) || $inventory[$key] < $quantity) {
            return false; // Không đủ hàng
        }

        $inventory[$key] -= $quantity; // Hành động trừ kho nằm ở đây
        $this->inventory = $inventory; // Gán lại mảng $inventory (đã bị trừ) vào thuộc tính của Model
        $this->save(); // lưu vào db
        
        $this->updateVisibility(); // Cập nhật trạng thái hiển thị (nếu hết hàng thì tự động ẩn)
        
        return true;
    }

    /**
     * Tăng tồn kho sản phẩm (Hoàn kho khi hủy đơn)
     */
    public function increaseStock(?string $color, ?string $size, int $quantity): bool
    {
        if (!$this->track_inventory) {
            return true; 
        }

        $key = $this->getInventoryKey($color, $size);
        $inventory = $this->inventory ?? [];
        
        // Tăng số lượng kho
        if (isset($inventory[$key])) {
            $inventory[$key] += $quantity;  //cộng số lượng bị hủy ($quantity) vào số lượng tồn kho hiện tại của sp đó
        } else {                                                              // vd: Kho đang có 10, hoàn 2 => Kho lên 12
            // Nếu key không tồn tại, tạo mới với số lượng
            $inventory[$key] = $quantity; 
        }

        // Cập nhật inventory và save
        $this->inventory = $inventory;
        $this->save();
        
        $this->updateVisibility(); // Cập nhật trạng thái hiển thị
        
        return true;
    }

    /**
     * Tự động cập nhật visibility (dùng khi admin nhập/xuất kho --> sau này có mần nhập kho)
     */
    public function updateVisibility(): void
    {
        if ($this->track_inventory) {
            $totalStock = array_sum($this->inventory ?? []);
            
            // Nếu có ít nhất 1 sản phẩm còn hàng → is_visible = true
            $this->is_visible = $totalStock > 0;
            $this->save();
        }
    }

    /**
     * FIX LỖI: Đảm bảo inventory luôn là Array
     * Xử lý trường hợp bị Double Encode (String lồng trong String)
     */
    public function getInventoryAttribute($value)
    {
        // Nếu value là null, trả về mảng rỗng
        if (is_null($value)) {
            return [];
        }

        // Nếu bản thân $value đã là mảng (do Laravel cast đúng), trả về luôn
        if (is_array($value)) {
            return $value;
        }

        // Nếu là string, thử decode
        $decoded = json_decode($value, true);

        // Nếu decode xong vẫn là string (trường hợp double encoded), decode lần nữa
        if (is_string($decoded)) {
            return json_decode($decoded, true) ?? [];
        }

        return $decoded ?? [];
    }

    /**
     * Helper: Lấy tổng tồn kho (Dùng cho view để gọn code)
     */
    public function getTotalStockAttribute(): int
    {
        // Vì đã có accessor getInventoryAttribute ở trên xử lý, 
        // nên $this->inventory chắc chắn là mảng.
        return array_sum($this->inventory ?? []);
    }
}