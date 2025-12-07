<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $checkout->invoice_no }}</title>
    @vite('resources/css/app.css')

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-white text-gray-800 p-10" onload="window.print()">

    {{-- HEADER --}}
    <div class="flex items-center gap-6 border-b pb-6 mb-5">
        <img src="/your-logo.png" class="w-20 h-20 object-contain" alt="Company Logo">

        <div>
            <h1 class="text-2xl font-bold">King Rooster Farm</h1>
            <p class="text-sm text-gray-600">Jl. Mawar No. 123, Bangkinang</p>
            <p class="text-sm text-gray-600">Phone: 0812-3456-7890</p>
            <p class="text-sm text-gray-600">Email: company@mail.com</p>
        </div>
    </div>

    {{-- INVOICE INFO --}}
    <div class="mt-8 grid grid-cols-2 gap-6">
        <div class="space-y-1">
            <p><span class="font-semibold">Invoice No:</span> {{ $checkout->invoice_no }}</p>
            <p><span class="font-semibold">Date:</span> {{ $checkout->created_at->format('d M Y H:i') }}</p>
            <p><span class="font-semibold">Pelanggan:</span> {{ $checkout->user->name }}</p>
        </div>

        <div class="space-y-1">
            <p><span class="font-semibold">Metode Pembayaran:</span> {{ ucfirst($checkout->payment_method->label()) }}</p>
            <p><span class="font-semibold">Metode Pengirman:</span> {{ ucfirst($checkout->delivery_method->label()) }}</p>
            <p><span class="font-semibold">Alamat:</span> {{ $checkout->address }}</p>
        </div>
    </div>

    {{-- ITEMS TABLE --}}
    <div class="mt-10">
        <table class="w-full border border-gray-300">
            <thead>
                <tr class="bg-gray-100 border-b text-black">
                    <th class="p-3 text-left font-semibold border-r">Product</th>
                    <th class="p-3 text-left font-semibold border-r">Catalog</th>
                    <th class="p-3 text-right font-semibold border-r">Qty</th>
                    <th class="p-3 text-right font-semibold border-r">Harga Satuan</th>
                    <th class="p-3 text-right font-semibold">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($checkout->items as $item)
                    <tr class="border-b">
                        <td class="p-3 border-r">{{ $item->nama }}</td>
                        <td class="p-3 border-r">{{ $item->catalog }}</td>
                        <td class="p-3 border-r text-right">{{ $item->qty }}</td>
                        <td class="p-3 border-r text-right">{{ number_format($item->harga, 0) }}</td>
                        <td class="p-3 text-right">{{ number_format($item->subtotal, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- TOTAL --}}
    <div class="mt-6 flex justify-end">
        <div class="text-right">
            <p class="text-xl font-bold">
                Total:
                {{ number_format($checkout->items->sum('subtotal'), 0) }}
            </p>
        </div>
    </div>

    {{-- FOOTER --}}
    <div class="mt-10 text-center text-gray-500 text-sm">
        Terimakasih atas pembelian anda!
    </div>

</body>

</html>
