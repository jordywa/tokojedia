<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartDetail extends Model
{
    use HasFactory;

    public $timestamps = false;

    public function user(){
        return $this->belongsTo(User::class, 'UserID');
    }

    public function product(){
        return $this->belongsTo(Product::class, 'ProductID', 'ProductID');
    }
}
