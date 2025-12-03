<div class="space-y-2">
    <x-ui.page-heading title="User" subtitle="Kelola Pengguna Aplikasi" />

    <div class="space-y-6">
        <flux:modal.trigger name="create-user">
            <flux:button variant="primary" icon="plus">Tambah User</flux:button>
        </flux:modal.trigger>
        <div class="w-full mt-2">
            <table class="w-full text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Nama</th>
                        <th>Status Pengguna</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($this->users as $p)
                    @teleport('body')
                        <livewire:admin.user.edit @success="$refresh" :user="$p" wire:key="edit-{{ $p->id }}"/>
                    @endteleport
                        <tr wire:key="user-{{ $p->id }}">
                            <td width="1%">{{ $loop->iteration }}</td>
                            <td>{{ $p->username }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->getRoleNames()->implode(', ') }}</td>
                            <td>
                                <flux:modal.trigger name="edit-user-{{ $p->id }}">
                                    <flux:button>Edit</flux:button>
                                </flux:modal.trigger>
                                <flux:button variant="danger" wire:click="delete({{ $p->id }})"
                                    wire:confirm="Hapus User Ini? Aksi Tidak Dapat Dikembalikan">Hapus</flux:button>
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
    <livewire:admin.user.create @success="$refresh" />
</div>
