<div>
    <flux:modal name="create-user" class="min-w-2/4">
        <div class="space-y-6">
            <div class="">
                <flux:heading>Tambah User Baru</flux:heading>
            </div>
            <flux:input label="Nama" wire:model="name" placeholder="Nama"></flux:input>
            <flux:input label="Username" wire:model="username" placeholder="Username"></flux:input>
            <flux:input label="Email" wire:model="email" placeholder="Email" type="email"></flux:input>
            <flux:input label="Password" wire:model="password" placeholder="Password" type="password"  viewable required></flux:input>
             <flux:input
                name="password_confirmation"
                :label="__('Confirm password')"
                type="password"
                required
                autocomplete="new-password"
                :placeholder="__('Confirm password')"
                wire:model="password_confirmation"
                viewable
            />
            <flux:select label="Status Pengguna" wire:model="role">
                <flux:select.option value="">-- Pilih Status Pengguna --</flux:select.option>
                @foreach (\App\Enum\UserRole::cases() as $role)
                    <flux:select.option value="{{ $role->value }}">{{ $role->label() }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:button wire:click="save" variant="primary">Simpan</flux:button>
        </div>
    </flux:modal>
</div>
