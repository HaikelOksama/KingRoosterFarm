<div class="relative">
    <div class="fixed z-50 w-full inset-0 bg-black/50 h-full top-0 left-0" wire:loading wire:transition wire:target="placeOrder">
        <div class="flex flex-col justify-center items-center h-full">
            <flux:icon.loading class="w-16 h-16 text-white" />
            <p class="text-white mt-4 text-lg font-semibold">Memproses pesanan Anda...</p>
        </div>
    </div>
    <main class="w-full">
        @if ($this->cart->cartProduct->count() > 0)
        <section class="max-w-5xl mx-auto px-4">

            <h1 class="text-3xl font-bold text-gray-900 mb-6">Checkout</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                {{-- The checkout info goes here (adress, payment method, delivery) --}}
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl shadow mb-6">
                        <h2 class="text-xl font-bold text-gray-800 mb-4">Informasi Pengiriman & Pembayaran</h2>

                        <div class="mb-6">
                            <label class="block text-gray-700 font-medium mb-1">Metode Pengiriman</label>
                            <flux:select wire:model.live="delivery_method" class="w-full border rounded-xl px-4 py-2">
                                <flux:select.option value="" disabled>-- Pilih Salah Satu --</flux:select.option>
                                @foreach (\App\Enum\DeliveryMethod::cases() as $deliv)
                                    <flux:select.option value="{{ $deliv->value }}">{{ $deliv->label() }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>
                        </div>

                        <div class="space-y-6">
                            <!-- Address -->
                            @if ($delivery_method == \App\Enum\DeliveryMethod::DELIVERY->value)
                                <div class="space-y-2" wire:transition>
                                    <label class="block text-gray-700 font-medium">Pengiriman</label>
                                    <div class="flex gap-2 flex-auto flex-wrap">
                                        <flux:input wire:model="kota" label="Kota" type="text"
                                            class="w-1/3 rounded" placeholder="Kota" />
                                        <flux:input wire:model="kecamatan" label="Kecamatan" type="text"
                                            class="w-1/3 rounded" placeholder="Kecamatan" />
                                        <flux:input wire:model="kelurahan" label="Kelurahan" type="text"
                                            class="w-1/3 rounded" placeholder="Kelurahan" />
                                        <flux:input wire:model="kode_pos" label="Kode Pos" type="text"
                                            class="w-1/3 rounded" placeholder="Kode Pos" />
                                    </div>
                                    <flux:input wire:model="hp" label="No. HP/Telpon" type="text" class="rounded"
                                        placeholder="Nomor yang dapat dihubungi" />
                                    <flux:textarea wire:model="alamat" class="w-full rounded" label="Alamat"
                                        placeholder="Masukkan alamat lengkap" />

                                    <flux:link wire:click="saveAddress" class="float-end">Simpan alamat ini</flux:link>
                                </div>
                            @endif
                            <!-- Payment Method -->
                            <div>
                                <label class="block text-gray-700 font-medium mb-1">Metode Pembayaran</label>
                                <flux:select wire:model="payment_method" class="w-full border rounded-xl px-4 py-2">
                                    <flux:select.option value="">-- Pilih Salah Satu --</flux:select.option>
                                    @foreach (\App\Enum\PaymentMethod::cases() as $p)
                                    <flux:select.option value="{{ $p->value }}">{{ $p->label() }}</flux:select.option>
                                    @endforeach
                                </flux:select>
                            </div>
                        </div>
                    </div>

                    <h2 class="text-xl font-bold text-gray-800 mb-4">Pesanan</h2>

                    @foreach ($this->cart->cartProduct as $p)
                        <livewire:customer.checkout.components.product :cp="$p"
                            wire:key="product-item-{{ $p->id }}" />
                    @endforeach
                </div>

                <!-- Summary -->
                <div class="bg-white p-6 rounded-2xl shadow h-fit">
                    <h2 class="text-xl font-bold text-gray-800 mb-4">Ringkasan</h2>

                    <div class="flex justify-between mb-4">
                        <span class="text-gray-700">Produk</span>
                        <span class="font-semibold text-gray-900">{{ $this->cart->cartProduct->count() }} Jenis</span>
                    </div>

                    <div class="flex justify-between mb-4">
                        <span class="text-gray-700">Total Produk Dipesan</span>
                        <span class="font-semibold text-gray-900">{{ $this->cart->cartProduct->sum('qty') }} Item</span>
                    </div>


                    <hr class="my-4" />

                    <div class="flex justify-between text-lg font-bold text-gray-900 mb-6">
                        <span>Total</span>
                        <span>Rp {{ number_format($this->cart->getSubtotal()) }}</span>
                    </div>

                    <button wire:click="placeOrder"
                        class="w-full py-3 bg-green-600 text-white rounded-xl hover:bg-green-500 transition shadow">
                        Buat Pesanan
                    </button>
                </div>

            </div>

        </section>
        @else
        <section class="max-w-5xl mx-auto my-auto px-4">
            <h2>Anda belum memiliki pesanan</h2>
        </section>
        @endif
        
    </main>

</div>
