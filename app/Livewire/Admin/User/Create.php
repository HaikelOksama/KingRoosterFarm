<?php

namespace App\Livewire\Admin\User;

use App\Actions\Fortify\PasswordValidationRules;
use App\Livewire\Trait\Toast;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    use PasswordValidationRules;

    use Toast;

    #[Validate('required|string|max:255')]
    public $name;

    public $password;
    public $password_confirmation;

    #[Validate('required|unique:users,username,{{user.id}}')]
    public $username;

    #[Validate('required|unique:users,email,{{user.id}}|email')]
    public $email;

    #[Validate('required|exists:roles,name')]
    public $role;

    public function render()
    {
        return view('livewire.admin.user.create');
    }

    public function save() {
        $this->validate();
        $validatedPassword = $this->validate([
            'password' => $this->passwordRules(),
        ]);
        $user = User::create([
            'username' => $this->username,
            'email' => $this->email,
            'name' => $this->name,
            'password' => Hash::make($validatedPassword['password']),
        ]);
        $user->syncRoles([$this->role]);
        $this->toastSuccess("User Ditambahkan");
        $this->reset('username', 'email', 'password', 'password_confirmation', 'name', 'role');
    }
}
