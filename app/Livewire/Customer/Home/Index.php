<?php

namespace App\Livewire\Customer\Home;

use App\Livewire\Customer\BaseCustomer;
use App\Models\Catalog;
use App\Models\Product;
use Livewire\Component;

class Index extends BaseCustomer
{
    public $catalogs;
    public $products;

    public function mount() {
        $this->catalogs = Catalog::all();
        $this->products = Product::with('catalog')->latest()->limit(6)->get();
    }

    public function render()
    {
        return view('livewire.customer.home.index');
    }
}
