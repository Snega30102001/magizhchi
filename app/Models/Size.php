<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Size extends Model
{
    use HasFactory;

    protected $fillable = ['product_id','sizes','size_quantity'];

    public function products()
    {
        return $this->belongsTo(Product::class , 'product_id');
    }
}
