<?php

namespace App\Models;

use App\Enum\CheckoutStatus;
use App\Enum\DeliveryMethod;
use App\Enum\PaymentMethod;
use Illuminate\Database\Eloquent\Model;

class Checkout extends Model
{
    public function user() {
        return $this->belongsTo(User::class);
    }

    public function items() {
        return $this->hasMany(CheckoutItem::class);
    }

    protected $casts = [
        'status' => CheckoutStatus::class,
        'delivery_method' => DeliveryMethod::class,
        'payment_method' => PaymentMethod::class
    ];
}
