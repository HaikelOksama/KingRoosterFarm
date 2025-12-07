<?php

namespace App\Livewire\Admin\Order;

use App\Enum\CheckoutStatus;
use App\Livewire\Trait\Toast;
use App\Models\Checkout;
use Livewire\Component;

class Edit extends Component
{
    use Toast;

    public Checkout $order;

    public $status;

    public function mount()
    {
        $this->status = $this->order->status->value;
    }

    public function update()
    {
        $this->order->update([
            'status' => CheckoutStatus::from($this->status)
        ]);

        $this->toastSuccess('Pesanan berhasil di update'); // listen on parent
    }

    public function render()
    {
        return view('livewire.admin.order.edit');
    }
}
