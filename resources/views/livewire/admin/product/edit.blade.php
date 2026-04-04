<div>
    <flux:modal name="edit-product-{{ $product->id }}" class="min-w-2/4">
        <div class="space-y-6">
            <div class="">
                <flux:heading>Edit Produk {{ $product->nama }}</flux:heading>
            </div>
            <flux:input label="Nama" wire:model="nama" placeholder="Nama Produk Baru"></flux:input>
            <flux:textarea label="Deskripsi Produk" wire:model="deskripsi" placeholder="Deskripsi Produk Ini"></flux:textarea>
            <flux:select label="Katalog" wire:model="catalog">
                <flux:select.option>-- Pilih Katalog Produk --</flux:select.option>
                @foreach ($this->catalogs as $c)
                    <flux:select.option value="{{ $c->id }}">{{ $c->name }}</flux:select.option>
                @endforeach
            </flux:select>
            <flux:input label="Harga" type="number" wire:model="harga"></flux:input>
            <flux:input label="Stok" type="number" wire:model="stock"></flux:input>
            <flux:input accept="image/*" type="file" wire:model="gambar" label="Ubah Gambar Produk (*jpg, *png)"></flux:input>
            <flux:button wire:click="save" variant="primary">Simpan</flux:button>
        </div>
    </flux:modal>
</div>
</div>
