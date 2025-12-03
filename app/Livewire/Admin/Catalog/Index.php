<?php

namespace App\Livewire\Admin\Catalog;

use App\Livewire\Trait\Toast;
use App\Models\Catalog;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title("Katalog")]
class Index extends Component
{
    use Toast;

    public function render()
    {
        return view('livewire.admin.catalog.index');
    }

    #[Computed()]
    public function catalogs() {
        return Catalog::all();
    }

    public function delete($id)
    {
        $catalog = Catalog::find($id);
        if ($catalog) {
            $catalog->delete();
            $this->toastSuccess("Katalog Dihapus");
            unset($this->catalogs);
        } else {
            $this->toastError("Katalog Tidak Ditemukan");
        }
    }

    #[On('success')]
    public function refreshCatalog() {
        unset($this->catalogs);
    }
}
