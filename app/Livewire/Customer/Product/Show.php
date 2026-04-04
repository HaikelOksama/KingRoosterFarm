<?php

namespace App\Livewire\Customer\Product;

use App\Livewire\Customer\BaseCustomer;
use App\Livewire\Customer\CartHeader;
use App\Livewire\Trait\Toast;
use App\Models\Product;
use App\Service\CartService;
use Livewire\Attributes\Validate;

class Show extends BaseCustomer
{

    use Toast;
    
    public Product $product;

    #[Validate('required|min:1')]
    public $qty = 1;

    public function render()
    {
        return view('livewire.customer.product.show');
    }

    public function addToCart() {
        if($this->product->stock <= 0) {
            $this->toastError("Stok Kosong");
            return;
        }
        $this->validate();
        CartService::addToCart($this->product, $this->qty);
        $this->toastSuccess("{$this->product->nama} Berhasil Ditambahkan Ke Keranjang");
        $this->dispatch('update')->to(CartHeader::class);
    }
}
