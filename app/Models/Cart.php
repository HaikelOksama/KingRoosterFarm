<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function cartProduct() {
        return $this->hasMany(CartProduct::class);
    }

    public function getSubtotal() {
        $sub = 0;
        $this->cartProduct->each(function($p) use (&$sub) {
            $sub += $p->qty * $p->product->harga;
        });

        return $sub;
    }
}
