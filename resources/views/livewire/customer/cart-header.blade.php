<div>
    <flux:dropdown position="top" align="end">

        <div class="flex justify-center items-center">
            <flux:button icon="shopping-cart" variant="ghost" size="sm">Keranjang
            </flux:button>
            @if (isset($this->cart) && $this->cart->cartProduct->count() > 0)
                <div class=" rounded-full w-[17px] h-[17px] flex justify-center items-center bg-red-500">
                    <p class="text-white font-extrabold p-0 m-0 text-[12px]">{{ $this->cart->cartProduct->count() }}</p>
                </div>
            @endif
        </div>

        <flux:menu keep-open class="w-1/4">
            @if (isset($this->cart))
                @forelse($this->cart->cartProduct as $p)
                    <flux:menu.separator />
                    <flux:menu.item>
                        <div class="flex justify-between items-center w-full">
                            <div class="flex gap-5">
                                <img src="{{ asset('storage/' . $p->product->image) }}" class="rounded-lg"
                                    width="20">
                                <flux:text>{{ $p->product->nama }}</flux:text>
                            </div>
                            <flux:badge icon="shopping-basket" color="emerald">{{ $p->qty }}</flux:badge>
                        </div>
                    </flux:menu.item>
                    <flux:separator></flux:separator>

                @empty
                    <flux:menu.item>
                        <flux:text>Masih belum ada item di keranjang anda</flux:text>
                    </flux:menu.item>
                @endforelse
                @if ($this->cart->cartProduct->count() > 0)
                    <flux:button wire:navigate :href="route('checkout.index')" variant="primary" size="sm"
                        class="w-full my-4" icon="shopping-bag">Checkout</flux:button>
                @endif
            @else
                <flux:menu.item>
                    <flux:text>Masih belum ada item di keranjang anda</flux:text>
                </flux:menu.item>
            @endif
        </flux:menu>

    </flux:dropdown>
</div>
