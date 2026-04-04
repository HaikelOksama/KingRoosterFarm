<?php

namespace App\Livewire\Admin\Order;

use App\Livewire\Trait\Toast;
use App\Models\Checkout;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Index extends Component
{

    use Toast;

    #[Computed()]
    public function orders()
    {
        return Checkout::with('items')->latest()->get();
    }

    #[On('success')]
    public function refreshList()
    {
        unset($this->orders);
    }

    public function render()
    {
        return view('livewire.admin.order.index');
    }

    public function cancelOrder($orderId) {
        $order = Checkout::findOrFail($orderId);

        if ($order->status === \App\Enum\CheckoutStatus::CANCELLED) {
            $this->toastError('Pesanan sudah dibatalkan sebelumnya');
            return;
        }

        DB::transaction(function () use ($order) {
            foreach($order->items as $item) {
                $product = $item->product;
                if ($product) {
                    $product->increment('stock', $item->qty);
                }
            }
            $order->update([
                'status' => \App\Enum\CheckoutStatus::CANCELLED
            ]);
        });
        
        $this->toastSuccess('Pesanan berhasil dibatalkan');
    }
}
