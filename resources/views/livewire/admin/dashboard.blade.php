<div>
    <header class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
        <p class="text-gray-600">Pintasan performa toko</p>
    </header>


    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Number of Products -->
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Produk</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $productCount }}</span>
        </div>


        <!-- Number of Catalogs -->
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Katalog</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $catalogCount }}</span>
        </div>


        <!-- Number of Customers -->
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Pelanggan Teregistrasi</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $customerCount }}</span>
        </div>


        <!-- Number of Orders -->
        <div class="col-span-full">
            <flux:text>Pintasan Penjualan</flux:text>
        </div>

        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Pesanan</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $orderCount }}</span>
        </div>

        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Pesanan Belum Diproses</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $pendingCount }}</span>
        </div>
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Pesanan Diantar</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $pendingCount }}</span>
        </div>
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Pesanan Selesai</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $completedCount }}</span>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Jumlah Pesanan Dibatalkan</span>
            <span class="text-3xl font-bold text-gray-900 mt-2">{{ $cancelledCount }}</span>
        </div>


        <!-- Total Sales -->
        <div class="bg-white p-6 rounded-xl shadow flex flex-col">
            <span class="text-gray-600 text-sm">Total Penjualan</span>
            <span class="text-3xl font-bold text-green-600 mt-2">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
        </div>
    </div>
</div>
