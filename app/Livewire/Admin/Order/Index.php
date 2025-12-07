<?php

namespace App\Livewire\Admin\Order;

use App\Models\Checkout;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{

    #[Computed()]
    public function orders()
    {
        return Checkout::with('items')->latest()->get();
    }

    #[On('success')]
    public function refreshList()
    {
        unset($this->orders);
    }

    public function render()
    {
        return view('livewire.admin.order.index');
    }

    

}
