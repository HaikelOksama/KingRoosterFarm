<div>
    <main class="w-full py-10 bg-gray-50">
        <!-- Page Title -->
        <section class="px-4 mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Produk</h1>
            <p class="text-gray-600">Semua produk dari King Rooster Farm</p>
        </section>

        <!-- Catalog Filter -->
        <section class="px-4 mb-8">
            <div class="flex gap-3 overflow-x-auto pb-2">
                <button wire:click="$set('catalog', '')"
                    class="px-4 py-2 {{ $catalog == '' ? 'bg-accent text-white' : '' }}  rounded-xl whitespace-nowrap hover:bg-accent transition">Semua</button>
                @foreach ($catalogs as $c)
                    <button wire:click="$set('catalog', '{{ $c->name }}')"
                        class="px-4 {{ $catalog == $c->name ? 'bg-accent text-white' : 'bg-white hover:bg-gray-100' }} py-2  border rounded-xl whitespace-nowrap  transition">{{ Str::ucfirst($c->name) }}</button>
                @endforeach
            </div>
        </section>

        <!-- Product Grid -->
        <section class="px-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($this->products as $p)
                    <div wire:key="product-{{ $p->id }}" class="bg-white rounded-2xl shadow hover:shadow-xl transition p-4 relative">
                        @if ($p->stock <= 0)
                            <div class="absolute inset-0 bg-white/60 backdrop-blur-[1px] z-10 flex items-center justify-center rounded-2xl">
                                <span class="bg-amber-600 text-white px-4 py-2 rounded-lg font-bold uppercase tracking-wider shadow-lg transform -rotate-12 border-2 border-white">
                                    Stok Kosong
                                </span>
                            </div>
                        @endif

                        <div class="w-full h-60 bg-cover bg-center rounded-xl"
                            style="background-image: url('{{ asset('storage/' . $p->image) }}');"></div>
                        <h3 class="mt-3 text-lg font-semibold text-gray-800">{{ $p->nama }}</h3>
                        <p class="text-sm text-gray-500">{{ $p->catalog->name }}</p>
                        <p class="mt-2 font-bold text-yellow-600 text-xl">Rp {{ number_format($p->harga) }}</p>
                        <flux:button variant="primary" class="mt-4 w-full py-2 transition" wire:navigate :href="route('products.show', $p)">Detail Produk
                        </flux:button>
                    </div>
                @endforeach
            </div>
            <div class="py-5">
                {{ $this->products->links() }}
            </div>
        </section>
    </main>

</div>
