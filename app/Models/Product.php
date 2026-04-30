<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'price_buy',
        'price_sale',
        'image',
        'qty',
        'detail',
        'description',
        'status',
        'brand_id',
        'category_id',
        'created_by',
        'updated_by',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id', 'id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'id');
    }

    public function orderdetails()
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function getDiscountAttribute()
    {
        if ($this->price_sale && $this->price_sale < $this->price_buy) {
            return round(100 - ($this->price_sale / $this->price_buy * 100));
        }
        return 0;
    }

    public function getHasSaleAttribute()   
    {
        return $this->price_sale 
            && $this->price_sale > 0 
            && $this->price_sale < $this->price_buy;
    }

    protected static function boot()
{
    parent::boot();

    static::creating(function ($product) {
        if (empty($product->slug)) {
            $product->slug = Str::slug($product->name);
        }
    });
}
}
