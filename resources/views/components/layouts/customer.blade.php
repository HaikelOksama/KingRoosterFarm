<x-layouts.app.header :title="$title ?? null">
    <flux:main>
        {{ $slot }}
        <footer class="mt-16 border-t bg-white">
            <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm text-gray-700">

                <!-- Company Info -->
                <div class="space-y-2">
                    <img src="{{ asset('logo.webp') }}" alt="" class="w-25">
                    <h3 class="text-lg font-semibold text-gray-900">King Rooster Farm</h3>
                    <p>Penjualan Ayam Bangkok Import & Lokal.</p>
                    <p class="text-gray-500">© {{ date('Y') }} King Rooster Farm. All rights reserved.</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Navigasi</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-orange-600">Beranda</a></li>
                        <li><a href="{{ route('products') }}" class="hover:text-orange-600">Katalog Produk</a></li>
                        <li><a href="{{ route('checkout.index') }}" class="hover:text-orange-600">Keranjang</a></li>
                        <li><a href="{{ route('orders.index') }}" class="hover:text-orange-600">Pesanan Saya</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-3">Kontak</h3>
                    <ul class="space-y-1">
                        <li>Telepon/Telegram: <span class="font-medium">081372352743</span></li>
                        <li>Facebook: <span class="font-medium">@naldikrf @kingroosterfam</span></li>
                        <li>Alamat: Pekanbaru, Indonesia</li>
                    </ul>
                </div>

            </div>
        </footer>
    </flux:main>
</x-layouts.app.header>
