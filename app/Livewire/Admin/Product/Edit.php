<?php

namespace App\Livewire\Admin\Product;

use App\Livewire\Trait\Toast;
use App\Models\Catalog;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use Toast, WithFileUploads;

    public Product $product;

    #[Validate('required')]
    public $nama;

    public $existingImage;
    
    #[Validate('nullable|file|max:5000|mimes:jpg,jpeg,png,webp')]
    public $gambar;

    #[Validate('nullable')]
    public $deskripsi;

    #[Validate('required|numeric')]
    public $harga;

    #[Validate('required|exists:catalogs,id')]
    public $catalog;

    #[Validate('required|numeric|min:0')]
    public $stock;

    public function mount() {
        $this->nama = $this->product->nama;
        $this->existingImage = $this->product->image;
        $this->deskripsi = $this->product->deskripsi;
        $this->harga = $this->product->harga;
        $this->catalog = $this->product->catalog->id;
        $this->stock = $this->product->stock;
    }

    public function render()
    {
        return view('livewire.admin.product.edit');
    }

    #[Computed()]
    public function catalogs() {
        return Catalog::all();
    }

    public function save() {
        $this->validate();

        $image = null;
        if ($this->gambar instanceof TemporaryUploadedFile) {
            if (!empty($this->existingImage) && Storage::disk('public')->exists($this->existingImage)) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $image = $this->gambar->storePublicly('product', 'public');
        } else {
            $image = $this->existingImage;
        }

        $this->product->update([
            'nama' => $this->nama,
            'deskripsi' => $this->deskripsi,
            'harga' => $this->harga,
            'image' => $image,
            'catalog_id' => $this->catalog,
            'stock' => $this->stock,
        ]);
        $this->reset('gambar');
        $this->existingImage = $image;
        $this->toastSuccess('Produk Berhasil Diupdate');
    }

}
