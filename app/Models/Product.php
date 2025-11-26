<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public $timestamps = false;
    public $primarykey = 'ProductID';

    public function transactionDetal(){
        return $this->hasMany(TransactionDetail::class, 'ProductID', 'ProductID');
    }

    public function shop(){
        return $this->belongsTo(Shop::class, 'ShopID');
    }

    public function cartDetail(){
        return $this->hasMany(CartDetail::class, 'ProductID', 'ProductID');
    }
}
