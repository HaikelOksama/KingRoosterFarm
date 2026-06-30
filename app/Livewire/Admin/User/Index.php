<?php

namespace App\Livewire\Admin\User;

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.user.index');
    }

    #[Computed()]
    public function users() {
        return User::all();
    }

    #[On('success')]
    public function refreshUsers() {
        unset($this->users);
    }

    public function delete($id) {
        User::findOrFail($id)->delete();
        unset($this->users);
    }
}
