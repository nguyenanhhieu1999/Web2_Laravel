<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    
    protected $table = 'order'; 

    public $timestamps = false; 

    protected $fillable = [
        'user_id', 'name', 'phone', 'email', 'address', 'note', 'created_at', 'status'
    ];
}
