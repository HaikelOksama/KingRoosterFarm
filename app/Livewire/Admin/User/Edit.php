<?php

namespace App\Livewire\Admin\User;

use App\Livewire\Trait\Toast;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Illuminate\Validation\Rules\Password as PasswordRule;

class Edit extends Component
{
    use Toast;

    public User $user;

    #[Validate('required|string|max:255')]
    public $name;

    public $password;

    #[Validate('required|unique:users,username,{{user.id}}')]
    public $username;

    #[Validate('required|unique:users,email,{{user.id}}|email')]
    public $email;

    #[Validate('required|exists:roles,name')]
    public $role;

    public function mount()
    {
        $this->name = $this->user->name;
        $this->username = $this->user->username;
        $this->email = $this->user->email;
        $this->role = $this->user->roles->first()?->name;
    }

    public function render()
    {
        return view('livewire.admin.user.edit');
    }

    public function save()
    {
        $validatedPassword = $this->validate([
            'password' => ['nullable', 'string', PasswordRule::defaults()],
        ]);

        $this->user->update([
            'name' => $this->name,
            'username' => $this->username,
            'email' => $this->email,
        ]);

        $this->user->roles()->detach();
        $this->user->syncRoles([$this->role]);
        if ($this->password) {
            $this->user->update(['password' => Hash::make($validatedPassword['password'])]);
        }

        $this->toastSuccess("User berhasil di update");
    }
}
