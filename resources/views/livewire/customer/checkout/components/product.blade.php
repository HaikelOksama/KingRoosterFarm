<div>
    <div class="bg-white p-4 rounded-2xl shadow flex items-center gap-4">
        <img src="{{ asset('storage/' . $cp->product->image) }}" class="w-24 h-24 object-cover rounded-xl" />

        <div class="flex-1">
            <h2 class="text-lg font-semibold text-gray-800">{{ $cp->product->nama }}</h2>
            <p class="text-sm text-gray-500">{{ $cp->product->catalog->name }}</p>

            <div class="flex items-center gap-3 mt-3">
                <label class="text-sm text-gray-700">Qty:</label>
                <flux:input x-on:change="console.log('sss')" wire:model.blur="qty" type="number" min="1" class="w-20 border rounded-lg px-3 py-2" />
            </div>
        </div>

        <div class="text-right">
            <p class="font-bold text-yellow-600 text-lg">Rp {{ number_format($cp->product->harga * $cp->qty) }}</p>
            <flux:button wire:confirm="Hapus produk ini dari keranjang?" wire:click="delete" variant="ghost" class="!text-red-500 text-sm mt-2 hover:underline">Hapus</flux:button>
        </div>
    </div>
</div>
