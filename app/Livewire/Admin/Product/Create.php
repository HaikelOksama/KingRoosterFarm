<?php

namespace App\Livewire\Admin\Product;

use App\Livewire\Trait\Toast;
use App\Models\Catalog;
use App\Models\Product;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Create extends Component
{
    use Toast, WithFileUploads;

    
    #[Validate('required')]
    public $nama;

    #[Validate('nullable|file|max:5000|mimes:jpg,jpeg,png,webp')]
    public $gambar;

    #[Validate('nullable')]
    public $deskripsi;

    #[Validate('required|numeric|min:1')]
    public $harga;

    #[Validate('required|exists:catalogs,id')]
    public $catalog;

    #[Validate('required|numeric|min:0')]
    public $stock;

    public function mount() {
        $this->stock = 0;
    }

    public function render()
    {
        return view('livewire.admin.product.create');
    }

    #[Computed()]
    public function catalogs() {
        return Catalog::all();
    }

    public function save() {
        $this->validate();

        $image = null;
        if ($this->gambar instanceof TemporaryUploadedFile) {
            $image = $this->gambar->storePublicly('product', 'public');
        }

        Product::create([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
            'image' => $image,
            'catalog_id' => $this->catalog,
            'stock' => $this->stock,
        ]);
        $this->reset('nama', 'deskripsi', 'harga', 'gambar', 'catalog', 'stock');
        $this->toastSuccess("Produk Berhasi Ditambahkan");
    }
}
