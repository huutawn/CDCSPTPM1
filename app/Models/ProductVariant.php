<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = [
        'product_id', 'sku', 'price', 'sale_price', 'stock', 
        'image_path', 'is_active', 'sort_order'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'sale_price' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // Relations
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variantAttributes()
    {
        return $this->hasMany(ProductVariantAttribute::class, 'product_variant_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'product_variant_id');
    }
public function getPublicUrlAttribute()
{
    if (empty($this->image_path)) {
        return asset('images/no-image.png'); // hoặc đường dẫn ảnh default của bạn
    }

    // Sinh URL từ MinIO (bên trong docker)
    $url = \Storage::disk('s3')->url($this->image_path);

    // Chuyển domain "minio:9000" sang "localhost:9000" để browser load được
    return str_replace('minio:9000', 'localhost:9000', $url);
}



    // Accessors
    public function getFinalPriceAttribute()
    {
        return $this->sale_price ?? $this->price;
    }

    public function getIsOnSaleAttribute()
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

    public function getDiscountPercentageAttribute()
    {
        return $this->is_on_sale 
            ? round((($this->price - $this->sale_price) / $this->price) * 100) 
            : 0;
    }

    // Display name: "Áo thun - Đỏ, M"
    public function getDisplayNameAttribute()
    {
        $attrNames = $this->variantAttributes->map(function ($va) {
            return $va->attributeValue->value;
        })->implode(', ');
        
        return $this->product->name . ($attrNames ? " - {$attrNames}" : '');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->where('stock', '>', 0);
    }
}
