<?php

namespace App\Livewire\Customer\Order;

use App\Livewire\Customer\BaseCustomer;
use App\Models\Checkout;
use Illuminate\Support\Facades\Auth;

class Index extends BaseCustomer
{

    public function render()
    {
        $orders = Checkout::where('user_id', Auth::id())
            ->latest()
            ->with('items')
            ->get();

        return view('livewire.customer.order.index', [
            'orders' => $orders
        ]);
    }
}
