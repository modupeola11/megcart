<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Saved extends Model{

    protected $table = "saved";
    protected $fillable = [
        'user_id',
        'seller_id',
        'product_id',
        'product_category',
        'product_name',
        'product_price',
        'product_quantity',
        'product_image',
    ];
}
