<div>
    <flux:modal name="edit-order-{{ $order->id }}" class="w-1/2">
        <flux:heading level="2">Detail Pesanan</flux:heading>

        <div class="mt-4 space-y-4">

            <div>
                <p class="text-sm text-gray-500">Invoice</p>
                <p class="font-bold">{{ $order->invoice_no }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Metode Pembayaran</p>
                <p class="font-semibold">{{ $order->payment_method->label() }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Metode Pengiriman</p>
                <p class="font-semibold">{{ $order->delivery_method->label() }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Alamat</p>
                <p>{{ $order->address }}</p>
            </div>

            <hr />

            {{-- ITEMS --}}
            <h3 class="font-bold text-lg">Produk</h3>
            <div class="space-y-2">
                @foreach ($order->items as $item)
                    <div class="flex justify-between border-b pb-1">
                        <span>{{ $item->nama }} ({{ $item->qty }}x)</span>
                        <span>Rp {{ number_format($item->subtotal) }}</span>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-between font-bold text-xl mt-4">
                <span>Total:</span>
                <span>Rp {{ number_format($order->items->sum('subtotal')) }}</span>
            </div>

            <hr />

            {{-- UPDATE STATUS --}}
            <div class="mt-4">
                <flux:select label="Status Pesanan" wire:model="status">
                    @foreach (\App\Enum\CheckoutStatus::cases() as $s)
                        @if ($s != \App\Enum\CheckoutStatus::CANCELLED)
                            <flux:select.option value="{{ $s->value }}">
                                {{ $s->label() }}
                            </flux:select.option>
                        @endif
                    @endforeach
                </flux:select>
            </div>
            @if($order->status != \App\Enum\CheckoutStatus::CANCELLED)
            <flux:button variant="primary" wire:click="update" @success.window="$dispatch('close')" class="mt-4">
                Simpan Perubahan
            </flux:button>
            @else
            <flux:button variant="primary" color="red" class="mt-4">
                Pesanan sudah dibatalkan
            </flux:button>
            @endif
        </div>
    </flux:modal>

</div>
