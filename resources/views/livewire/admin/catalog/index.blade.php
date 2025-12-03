<div class="space-y-2">
    <x-ui.page-heading title="Katalog" subtitle="Katalog Produk" />
    <div class="space-y-6">
        <flux:modal.trigger name="create-catalog">
            <flux:button variant="primary" icon="plus">Tambah Katalog</flux:button>
        </flux:modal.trigger>
        <div class="w-full mt-2">
            <table class="w-full text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->catalogs as $c)
                    @teleport('body')
                        <livewire:admin.catalog.edit @success="$refresh" :catalog="$c"/>
                    @endteleport
                        <tr wire:key="catalog-{{ $c->id }}">
                            <td width="1%">{{ $loop->iteration }}</td>
                            <td>{{ $c->name }}</td>
                            <td>
                                <flux:modal.trigger name="edit-catalog-{{ $c->id }}">
                                    <flux:button>Edit</flux:button>
                                </flux:modal.trigger>
                                <flux:button variant="danger" wire:click="delete({{ $c->id }})"
                                    wire:confirm="Hapus Katalog Ini?">Hapus</flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2">Belum Ada Katalog Produk</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <livewire:admin.catalog.create @success="$refresh" />
</div>
