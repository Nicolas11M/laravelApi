<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // Definimos la relación con los productos
    public function products()
    {
        // 'order_product' es el nombre de tu tabla pivote
        // withPivot nos permite acceder a los campos extra como 'price' y 'cantidad'
        return $this->belongsToMany(Product::class, 'order_product')
                    ->withPivot('price', 'cantidad')
                    ->withTimestamps();
    }
}