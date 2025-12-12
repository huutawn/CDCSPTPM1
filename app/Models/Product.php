<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;

class Product extends Model
{
    use Searchable;

    protected $fillable = [
        'category_id', 'name', 'slug', 'description', 
        'specifications', 'brand', 'is_active', 'is_featured'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    // Relations
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    // **NEW: Variants relations**
    public function variants()
    {
        return $this->hasMany(ProductVariant::class)->orderBy('sort_order');
    }

    public function activeVariants()
    {
        return $this->hasMany(ProductVariant::class)->active()->inStock();
    }

    // Accessors (price min/max từ variants)
    public function getMinPriceAttribute()
    {
        return $this->variants()->min('price') ?? 0;
    }

    public function getMaxPriceAttribute()
    {
        return $this->variants()->max('price') ?? 0;
    }

    public function getPriceRangeAttribute()
    {
        $min = $this->min_price;
        $max = $this->max_price;
        return $min == $max 
            ? number_format($min, 0, ',', '.') . '₫' 
            : number_format($min, 0, ',', '.') . '₫ - ' . number_format($max, 0, ',', '.') . '₫';
    }
public function getMinVariantPriceAttribute()
{
    return $this->variants()->min('price') ?? $this->price;
}
    public function getTotalStockAttribute()
    {
        return $this->variants()->sum('stock');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInStock($query)
    {
        return $query->whereHas('variants', fn($q) => $q->where('stock', '>', 0));
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function toSearchableArray()
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'brand' => $this->brand,
            'category_id' => $this->category_id,
            'is_active' => $this->is_active,
        ];
    }
}
