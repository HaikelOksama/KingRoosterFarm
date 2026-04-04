<div class="space-y-2">
    <x-ui.page-heading title="Pesanan" subtitle="Daftar Semua Pesanan" />

    <div class="space-y-6">

        <div class="w-full mt-2">
            <table class="w-full text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Invoice</th>
                        <th>Tanggal Pemesanan</th>
                        <th>User</th>
                        <th>Total Item</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($this->orders as $o)
                            <livewire:admin.order.edit 
                                :order="$o" 
                                wire:key="edit-order-modal-{{ $o->id }}"
                                @success="$refresh"
                            />

                        <tr wire:key="order-{{ $o->id }}">
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-semibold">{{ $o->invoice_no }}</td>
                            <td class="font-semibold">{{ $o->created_at->format('d F Y H:i') }}</td>
                            <td>{{ $o->user?->name }}</td>

                            <td>{{ $o->items->sum('qty') }} item</td>

                            <td>
                                Rp {{ number_format($o->items->sum('subtotal')) }}
                            </td>

                            <td>
                                <span   @class([
                                        'bg-blue-100 text-blue-700' => $o->status === \App\Enum\CheckoutStatus::ORDERED,
                                        'bg-yellow-100 text-yellow-700' => $o->status === \App\Enum\CheckoutStatus::PROCESSED,
                                        'bg-indigo-100 text-indigo-700' => $o->status === \App\Enum\CheckoutStatus::DELIVERED,
                                        'bg-red-100 text-red-700' => $o->status === \App\Enum\CheckoutStatus::CANCELLED,
                                        'bg-green-100 text-green-700' => $o->status === \App\Enum\CheckoutStatus::COMPLETED,
                                        "px-3 py-1 rounded-xl text-sm"
                                    ])>
                                    {{ $o->status->label() }}
                                </span>
                            </td>

                            <td class="space-x-2">
                                <flux:modal.trigger name="edit-order-{{ $o->id }}">
                                    <flux:button variant="primary" size="sm" color="yellow">Edit</flux:button>
                                </flux:modal.trigger>
                                <flux:button variant="primary" size="sm" color="red" 
                                wire:confirm="Anda yakin ingin membatalkan pesanan ini? Stok semua barang akan dikembalikan dan aksi ini tidak dapat dibatalkan"
                                wire:click="cancelOrder({{ $o->id }})"
                                :disabled="$o->status === \App\Enum\CheckoutStatus::CANCELLED"
                                >Batalkan</flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">Belum Ada Pesanan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
