<?php

namespace App\Livewire\Admin\Catalog;

use App\Livewire\Trait\Toast;
use App\Models\Catalog;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{

    use Toast;

    #[Validate('required|unique:catalogs,name')]
    public $name;

    public function render()
    {
        return view('livewire.admin.catalog.create');
    }

    public function save() {
        $this->validate();
        $catalog = new Catalog();
        $catalog->name = $this->name;
        $catalog->save();
        $this->toastSuccess("Katalog Ditambahkan");
        $this->reset('name');
    }
}
