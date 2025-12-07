<div>
    <main class="w-full py-10 bg-gray-50">
        <!-- Hero Section -->
        <section class="relative w-full rounded-2xl overflow-hidden mb-12">
            <div class="absolute inset-0 bg-black/40"></div>
            <img src="https://images.stockcake.com/public/b/4/a/b4a23bc4-6168-4f63-9e29-29351f3468fe_large/rustic-farm-life-stockcake.jpg"
                class="w-full h-[340px] object-cover" />
            <div class="absolute inset-0 flex flex-col items-center justify-center text-white text-center px-6">
                <h1 class="text-4xl font-bold drop-shadow">King Rooster Farm</h1>
                <p class="mt-2 text-lg opacity-90">Lorem Ipsum
                    "Neque porro quisquam est qui dolorem ipsum quia dolor sit amet, consectetur, adipisci velit..."</p>
                <button
                    class="mt-5 px-6 py-3 bg-yellow-400 text-gray-900 font-semibold rounded-xl shadow-lg hover:bg-yellow-300 transition">Shop
                    Now</button>
            </div>
        </section>

        <!-- Catalog Section -->
        <section class="mb-10 px-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Katalog Toko</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($catalogs as $c)
                    <a href="{{ route('products', ['catalog' => $c->name]) }}" wire:navigate
                        class="bg-white shadow rounded-xl p-4 hover:shadow-lg transition cursor-pointer">
                        <flux:icon.shopping-basket class="w-full h-28 bg-cover bg-center rounded-lg text-green-800">
                        </flux:icon.shopping-basket>
                        <p class="mt-3 font-semibold text-gray-700 text-center">{{ Str::ucfirst($c->name) }}</p>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- Featured Products -->
        <section class="px-4" id="feat-product">
            <div class="flex justify-between w-full">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Produk Unggulan Kami</h2>
                <flux:button class="rounded-xl" variant="primary" icon="log-in" wire:navigate
                    :href="route('products')">Temukan Semua Produk Kami</flux:button>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach ($products as $p)
                    <div class="bg-white rounded-2xl shadow hover:shadow-xl transition p-4">
                        <div class="w-full h-70 bg-cover bg-center rounded-xl"
                            style="background-image: url('{{ asset('storage/' . $p->image) }}');">
                        </div>
                        <h3 class="mt-3 text-lg font-semibold text-gray-800">{{ $p->nama }}</h3>
                        <p class="text-sm text-gray-500">{{ $p->catalog->name }}</p>
                        <p class="mt-2 font-bold text-yellow-600 text-xl">Rp {{ number_format($p->harga) }}</p>
                        <flux:button variant="primary" class="mt-4 w-full py-2 transition" wire:navigate
                            :href="route('products.show', $p)">Detail Produk</flux:button>
                    </div>
                @endforeach
            </div>
        </section>
    </main>

</div>
