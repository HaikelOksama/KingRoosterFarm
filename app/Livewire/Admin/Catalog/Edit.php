<?php

namespace App\Livewire\Admin\Catalog;

use App\Livewire\Trait\Toast;
use App\Models\Catalog;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Edit extends Component
{
    use Toast;
    
    public Catalog $catalog;

    #[Validate('required|unique:catalogs,name')]
    public $name;

    public function mount() {
        $this->name = $this->catalog->name;
    }

    public function render()
    {
        return view('livewire.admin.catalog.edit');
    }

    public function save() {
        $this->validate();
        $this->catalog->update(['name' => $this->name]);
        $this->toastSuccess("Katalog Berhasil Diupdate");
    }
}
