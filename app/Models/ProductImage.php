<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ProductImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'image_path',
        'is_primary',
        'sort_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
    ];

    // Relationships
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Accessor for full image URL
    public function getImageUrlAttribute()
    {
        return Storage::disk('s3')->url($this->image_path);
    }
public function getPublicUrlAttribute()
{
    // Tạo URL storage
    $url = \Storage::disk('s3')->url($this->image_path);

    // Thay domain minio (chạy cho PHP nội bộ docker) thành localhost cho browser
    return str_replace('minio:9000', 'localhost:9000', $url);
}
    // Delete image from storage when model is deleted
    protected static function boot()
    {
        parent::boot();
        
        static::deleting(function ($image) {
            Storage::disk('s3')->delete($image->image_path);
        });
    }
    //
}
