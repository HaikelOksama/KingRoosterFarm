<?php

namespace App\Livewire\Customer\Checkout\Components;

use App\Livewire\Customer\Checkout\Index;
use App\Livewire\Trait\Toast;
use App\Models\CartProduct;
use Livewire\Component;

class Product extends Component
{
    use Toast;

    public CartProduct $cp;
    public $qty;
    public $stock;

    public function mount()
    {
        $this->qty = $this->cp->qty;
        $this->stock = $this->cp->product->stock;
    }

    public function updatedQty($value)
    {
        $this->cp->qty = $value;
        $this->cp->save();
        $this->dispatch('updatedCart')->to(Index::class);
    }

    public function delete()
    {
        $this->cp->delete();
        $this->toastError("Produk berhasil dihapus");
        $this->dispatch('updatedCart')->to(Index::class);
    }

    public function render()
    {
        return view('livewire.customer.checkout.components.product');
    }
}
