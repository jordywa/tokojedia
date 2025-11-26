<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;


    public $timestamps = false;
    protected $primaryKey = 'ShopID';

    public function user(){
        return $this->belongsTo(User::class, 'UserIDSeller');
    }

    public function product(){
        return $this->hasMany(Product::class, 'ShopID');
    }
}
