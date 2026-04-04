<?php

namespace App\Livewire\Customer\Product;

use App\Livewire\Customer\BaseCustomer;
use App\Models\Catalog;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;

class Index extends BaseCustomer
{

    #[Url()]
    public $catalog = '';

    public $catalogs;

    public function mount() {
        $this->catalogs = Catalog::all();
    }

    public function render()
    {
        return view('livewire.customer.product.index');
    }

    #[Computed()]
    public function products() {
        return Product::when($this->catalog, function ($q) {
            $q->whereHas('catalog', callback: function($q) {
                $q->where('name', $this->catalog);
            });
        })
        ->orderByRaw('stock = 0 asc')
        ->latest()
        ->paginate(20);
    }

}
