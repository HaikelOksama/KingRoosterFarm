<div class="max-w-5xl mx-auto px-4 py-10">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Pesanan Saya</h1>

    @if ($orders->isEmpty())
        <div class="bg-white p-6 rounded-2xl shadow text-center">
            <p class="text-gray-600 text-lg">Anda belum memiliki pesanan.</p>
        </div>
    @else
        <div class="space-y-6">
            @foreach ($orders as $order)
                <div class="bg-white shadow rounded-2xl p-6">

                    {{-- Header --}}
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-sm text-gray-500">Invoice</p>
                            <p class="font-semibold">{{ $order->invoice_no }}</p>
                        </div>

                        <span @class([
                                        'bg-blue-100 text-blue-700' => $order->status === \App\Enum\CheckoutStatus::ORDERED,
                                        'bg-yellow-100 text-yellow-700' => $order->status === \App\Enum\CheckoutStatus::PROCESSED,
                                        'bg-indigo-100 text-indigo-700' => $order->status === \App\Enum\CheckoutStatus::DELIVERED,
                                        'bg-red-100 text-red-700' => $order->status === \App\Enum\CheckoutStatus::CANCELLED,
                                        'bg-green-100 text-green-700' => $order->status === \App\Enum\CheckoutStatus::COMPLETED,
                                        "px-3 py-1 rounded-xl text-sm"
                                    ])>
                            {{ $order->status->label() }}
                        </span>
                    </div>

                    {{-- Items --}}
                    <div class="space-y-2 mb-4 border-t pt-4">
                        @foreach ($order->items as $item)
                            <div class="flex justify-between">
                                <p class="text-gray-800">{{ $item->nama }} ({{ $item->qty }}x)</p>
                                <p class="font-semibold">Rp {{ number_format($item->subtotal) }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="flex justify-between font-semibold text-lg mb-4">
                        <span>Total</span>
                        <span>Rp {{ number_format($order->items->sum('subtotal')) }}</span>
                    </div>

                    {{-- Footer --}}
                    <div class="flex justify-between items-center">
                        <p class="text-sm text-gray-500">
                            Tanggal: {{ $order->created_at->format('d M Y, H:i') }}
                        </p>

                        <div class="flex gap-3">
                            <a href="{{ route('checkout.show', $order) }}"
                                class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-xl transition">
                                Detail
                            </a>

                            <a href="{{ route('checkout.invoice', $order) }}"
                                class="px-4 py-2 bg-green-600 hover:bg-green-500 text-white rounded-xl transition">
                                Cetak
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @endif
</div>
