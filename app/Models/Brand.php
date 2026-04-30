<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Product;

class Brand extends Model
{
    use SoftDeletes;

    protected $table = 'brand';

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'status'
    ];

    public function products()
    {
        return $this->hasMany(Product::class, 'brand_id', 'id');
    }
}