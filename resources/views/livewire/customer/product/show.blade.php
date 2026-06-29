<div>
    <main class="w-full py-10 bg-gray-50">
        <section class="max-w-6xl mx-auto px-4 grid grid-cols-1 md:grid-cols-2 gap-10">

            <!-- Left: Product Image -->
            <div class="bg-white rounded-2xl shadow p-4 flex items-center justify-center">
                <img src="{{ asset('storage/' . $product->image) }}"
                    class="w-full max-h-[450px] object-cover rounded-xl" />
            </div>

            <!-- Right: Details -->
            <div class="flex flex-col justify-center" x-data="{ stock: {{ $product->stock }}, qty: $wire.entangle('qty') }">
                <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $product->nama }}</h1>
                <p class="text-gray-500 text-sm mb-4">Kategori: <span
                        class="font-semibold">{{ $product->catalog->name }}</span></p>

                <p class="text-4xl font-bold text-yellow-600 mb-6">Rp {{ number_format($product->harga) }}</p>

                <p class="text-gray-700 leading-relaxed mb-6">
                    {{ $product->deskripsi }}
                </p>


                <div class="flex items-center gap-3 mb-6">
                    <label class="text-gray-700 font-medium">Jumlah:</label>
                    <flux:input x-model.number="qty" type="number" min="1"
                        class="w-20 border rounded-lg px-3 py-2" />
                </div>
                <p x-show="qty > stock" class="text-red-500 text-sm mb-4" x-cloak>Stok tidak cukup</p>
                <div class="mb-6">
                    <p class="text-sm text-gray-600">
                        Stok Tersedia: <span
                            class="font-bold {{ $product->stock > 0 ? 'text-green-600' : 'text-red-600' }}">{{ $product->stock }}</span>
                    </p>
                </div>
                @if (!auth()->check())
                    <flux:button variant="primary" color="red" class="w-full md:w-1/2 py-3 transition shadow"
                        :href="route('login')">
                        Silahkan Login Untuk Bertransaksi
                    </flux:button>
                @else
                    @if ($product->stock > 0)
                        <flux:button variant="primary" wire:click="addToCart" x-bind:disabled="qty > stock || qty < 1"
                            class="w-full md:w-1/2 py-3  transition shadow">
                            Tambahkan Ke Keranjang
                        </flux:button>
                    @else
                        <flux:button variant="primary" color="red" class="w-full md:w-1/2 py-3 transition shadow"
                            disabled>
                            Stok Kosong
                        </flux:button>
                    @endif
                @endif
            </div>

        </section>
    </main>

</div>
