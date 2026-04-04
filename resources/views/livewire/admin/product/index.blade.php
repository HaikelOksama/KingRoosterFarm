<div class="space-y-2">
    <x-ui.page-heading title="Produk" subtitle="Listing Seluruh Produk Penjualan" />
    <div class="space-y-6">
        <flux:modal.trigger name="create-product">
            <flux:button variant="primary" icon="plus">Tambah Produk</flux:button>
        </flux:modal.trigger>
        <div class="w-full mt-2">
            <table class="w-full text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Katalog</th>
                        <th>Gambar</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->products as $p)
                        <livewire:admin.product.edit @success="$refresh" :product="$p" wire:key="edit-{{ $p->id }}"/>
                        <tr wire:key="product-{{ $p->id }}">
                            <td width="1%">{{ $loop->iteration }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->catalog->name }}</td>
                            <td>
                                <img src="{{ asset('storage/'.$p->image) }}" alt="" class="w-20 inline-block">
                            </td>
                            <td>Rp. {{ number_format($p->harga)  }}</td>
                            <td @class([
                                'text-green-500' => $p->stock > 0,
                                'text-red-500' => $p->stock <= 0,
                            ])>{{ $p->stock }}</td>
                            <td>
                                <flux:modal.trigger name="edit-product-{{ $p->id }}">
                                    <flux:button>Edit</flux:button>
                                </flux:modal.trigger>
                                <flux:button variant="danger" wire:click="delete({{ $p->id }})"
                                    wire:confirm="Hapus Produk Ini?">Hapus</flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Belum Ada Produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <livewire:admin.product.create @success="$refresh" />
</div>
