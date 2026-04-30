<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Contact extends Model
{
    protected $table = 'contact';
    
    public $timestamps = false; 

    protected $fillable = [
        'user_id', 'name', 'email', 'phone', 'title', 'content', 'replay_id', 'status', 'created_at'
    ];
}
