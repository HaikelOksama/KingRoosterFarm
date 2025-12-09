<div>

    <div class="flex justify-end mb-4">
        <a target="__blank" href="{{ route('checkout.invoice', $checkout) }}"
            class="px-4 py-2 bg-blue-600 text-white rounded">
            Print Invoice
        </a>
    </div>

    <main id="print-area" class="w-full py-10 bg-gray-50">
        <section class="max-w-5xl mx-auto px-4">

            <h1 class="text-3xl font-bold text-gray-900 mb-6">
                Detail Pesanan
            </h1>

            <!-- Top Invoice Card -->
            <div class="bg-white rounded-2xl shadow p-6 mb-8">
                <div class="flex justify-between items-start flex-wrap gap-4">

                    <div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-1">
                            Invoice: {{ $checkout->invoice_no }}
                        </h2>
                        <p class="text-gray-600 text-sm">
                            Tanggal Pesanan: {{ $checkout->created_at->format('d M Y, H:i') }}
                        </p>
                        <p class="text-gray-600 text-sm">
                            Status:
                            <span class="font-semibold text-green-600">
                                {{ $checkout->status->label() }}
                            </span>
                        </p>
                    </div>

                    <div class="text-right">
                        <p class="text-gray-700">
                            <span class="font-semibold">Metode Pembayaran:</span>
                            {{ ucfirst($checkout->payment_method->label()) }}
                        </p>
                        <p class="text-gray-700">
                            <span class="font-semibold">Pengiriman:</span>
                            {{ $checkout->delivery_method->label() }}
                        </p>
                    </div>
                </div>

                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-5 rounded-xl shadow-sm my-4">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h2 class="text-lg font-semibold text-yellow-800">
                            Petunjuk Pembayaran ({{ $checkout->payment_method->label() }})
                        </h2>
                    </div>

                    <div class="mt-3 text-sm text-gray-700">
                        @switch($checkout->payment_method)
                            @case(\App\Enum\PaymentMethod::TRANSFER)
                                <p>
                                    Silakan lakukan <span class="font-semibold">Transfer Bank</span> ke rekening berikut:
                                </p>

                                <ul class="mt-2 ml-4 list-disc text-gray-800">
                                    <li><strong>BANK:</strong> BRI</li>
                                    <li><strong>No Rekening:</strong> 540801027667573</li>
                                    <li><strong>Atas Nama:</strong> Rinaldi.n</li>
                                </ul>

                                <p class="mt-3 font-extrabold text-lg text-blue-700">Setelah transfer,  mohon kirimkan screenshot bukti pembayaran ke admin kami ke nomor : 081372352743</p>
                            @break

                            @case(\App\Enum\PaymentMethod::DANA)
                                <p>
                                    Silakan lakukan pembayaran melalui <span class="font-semibold">DANA</span> ke nomor:
                                </p>

                                <ul class="mt-2 ml-4 list-disc text-gray-800">
                                    <li><strong>No DANA:</strong> 0812-3456-7890</li>
                                    <li><strong>Nama:</strong> King Rooster Farm</li>
                                </ul>

                                <p class="mt-3">Setelah pembayaran, mohon kirimkan screenshot bukti pembayaran ke admin kami ke nomor : 081372352743</p>
                            @break

                            @case(\App\Enum\PaymentMethod::COD)
                                <p>
                                    Anda memilih <span class="font-semibold">Cash On Delivery</span>.
                                    Silakan siapkan uang pas saat kurir tiba / Pada saat menjemput pesanan ke Toko
                                </p>
                            @break
                        @endswitch
                    </div>
                </div>


                <!-- Address Section -->
                @if ($checkout->delivery_method === \App\Enum\DeliveryMethod::DELIVERY)
                    <div class="mt-4 bg-gray-50 p-4 rounded-xl border">
                        <h3 class="font-semibold text-gray-800 mb-1">Alamat Pengiriman:</h3>
                        <p class="text-gray-700 text-sm leading-relaxed">
                            {{ $checkout->address }}
                        </p>
                    </div>
                @endif
            </div>

            <!-- Product List -->
            <div class="bg-white p-6 rounded-2xl shadow mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Produk Dipesan</h2>

                <div class="space-y-4">
                    @foreach ($checkout->items as $item)
                        <div class="flex justify-between items-start border-b pb-4">
                            <div>
                                <p class="font-semibold text-gray-900 text-lg">
                                    {{ $item->nama }}
                                </p>
                                <p class="text-gray-500 text-sm">
                                    Kategori: {{ $item->catalog }}
                                </p>
                                <p class="text-gray-500 text-sm">
                                    Qty: {{ $item->qty }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="text-gray-700 font-semibold">
                                    Rp {{ number_format($item->harga) }}
                                </p>
                                <p class="text-gray-900 font-bold text-lg">
                                    Rp {{ number_format($item->subtotal) }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Summary -->
            <div class="bg-white p-6 rounded-2xl shadow mb-8">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan Pembayaran</h2>

                <div class="flex justify-between mb-3">
                    <span class="text-gray-600">Total Item</span>
                    <span class="font-semibold">{{ $checkout->items->sum('qty') }} item</span>
                </div>

                <div class="flex justify-between mb-3">
                    <span class="text-gray-600">Total Produk</span>
                    <span class="font-semibold">{{ $checkout->items->count() }} jenis</span>
                </div>

                <hr class="my-4">

                <div class="flex justify-between text-xl font-bold text-gray-900">
                    <span>Total Pembayaran</span>
                    <span>
                        Rp {{ number_format($checkout->items->sum('subtotal')) }}
                    </span>
                </div>
            </div>



        </section>
    </main>

</div>
