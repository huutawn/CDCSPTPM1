<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttributeValue extends Model
{
    protected $fillable = ['attribute_id', 'value', 'hex_color', 'sort_order'];

    // Relations
    public function attribute()
    {
        return $this->belongsTo(Attribute::class);
    }

    public function productVariantAttributes()
    {
        return $this->hasMany(ProductVariantAttribute::class);
    }
}
