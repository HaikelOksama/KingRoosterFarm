<div>
    <flux:modal name="edit-catalog-{{ $catalog->id }}" class="min-w-2/4">
        <div class="space-y-6">
            <div class="">
                <flux:heading>Ubah Katalog {{ $catalog->name }}</flux:heading>
            </div>
            <flux:input label="Nama" wire:model="name" placeholder="Nama Katalog Baru"></flux:input>
            <flux:button wire:click="save">Simpan</flux:button>
        </div>
    </flux:modal>
</div>
