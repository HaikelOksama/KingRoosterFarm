<?php

namespace App\Livewire\Customer;

use App\Models\Cart;
use App\Service\CartService;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class CartHeader extends Component
{

    // public function mount() {
    //     dd($this->cart->cartProduct);
    // }

    public function render()
    {
        return view('livewire.customer.cart-header');
    }

    #[Computed()]
    public function cart() {
        return Cart::with('cartProduct.product.catalog')->withCount('cartProduct')->where('user_id', auth()->id())->first();
    }

    #[On('update')]
    public function updateCart() {
        unset($this->cart);
    }

}
