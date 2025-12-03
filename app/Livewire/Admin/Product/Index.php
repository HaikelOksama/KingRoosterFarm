<?php

namespace App\Livewire\Admin\Product;

use App\Livewire\Trait\Toast;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Produk')]
class Index extends Component
{

    use Toast;

    public function render()
    {
        return view('livewire.admin.product.index');
    }

    #[Computed()]
    public function products() {
        return Product::all();
    }

    public function delete($id) {
        $product = Product::find($id);
        if ($product->image && Storage::disk('public')->exists($product->image)) Storage::disk('public')->delete($product->image);
        $product->delete();
        $this->toastSuccess('Produk Dihapus');
    }

    #[On('success')]
    public function refreshProduct() {
        unset($this->products);
    }
}
