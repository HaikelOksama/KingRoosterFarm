<?php

namespace App\Livewire\Customer\Checkout;

use App\Livewire\Customer\BaseCustomer;
use App\Models\Checkout;
use Livewire\Component;

class Show extends BaseCustomer
{
    public Checkout $checkout;

    public function render()
    {
        return view('livewire.customer.checkout.show');
    }
}
