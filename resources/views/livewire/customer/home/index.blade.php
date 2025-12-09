<div>
    <main class="w-full py-10 ">
        <!-- Hero Section -->
        <div class="w-full mb-10 bg-[#e7e1d5] border-b border-[#e5dcc7]">
            <div class="max-w-7xl mx-auto px-6 py-6 flex items-center gap-6">

                <!-- Logo -->
                <div class="flex-shrink-0">
                    <img src="{{ asset('logo2.webp') }}" alt="King Rooster Farm" class="w-100 h-auto">
                </div>

                <!-- Text -->
                <div class="flex flex-col text-right w-full">
                    <h1 class="header-title text-4xl font-bold text-[#2a2a2a] leading-tight">
                        Peternakan Ayam Bangkok
                    </h1>
                    <h2 class="header-title text-2xl text-[#3a3a3a]">
                        Import dan Lokal
                    </h2>
                    <flux:spacer></flux:spacer>
                    <h3  class="header-title text-lg text-[#3a3a3a]">Since 2010</h3>
                </div>

            </div>
        </div>


        <!-- Catalog Section -->
        <section class="mb-10 px-4">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Katalog Toko</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($catalogs as $c)
                    <a href="{{ route('products', ['catalog' => $c->name]) }}" wire:navigate
                        class="bg-white shadow rounded-xl p-4 hover:shadow-lg transition cursor-pointer">
                        <flux:icon.shopping-basket class="w-full h-20 bg-cover bg-center rounded-lg text-accent">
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
                        <div class="w-full h-80 bg-cover bg-center rounded-xl"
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
