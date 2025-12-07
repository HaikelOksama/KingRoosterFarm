<?php

namespace App\Livewire\Admin;

use App\Enum\CheckoutStatus;
use App\Models\Catalog;
use App\Models\Checkout;
use App\Models\CheckoutItem;
use App\Models\Product;
use App\Models\User;
use Livewire\Component;

class Dashboard extends Component
{

    public int $productCount = 0;
    public int $catalogCount = 0;
    public int $customerCount = 0;
    public int $orderCount = 0;
    public int $pendingCount = 0;
    public int $processedCount = 0;
    public int $deliveredCount = 0;
    public int $completedCount = 0;
    public int $cancelledCount = 0;
    public float $totalSales = 0;


    public function mount()
    {
        $this->productCount = Product::count();
        $this->catalogCount = Catalog::count();


        $this->customerCount = User::whereHas('roles', function ($q) {
            $q->where('name', 'customer');
        })->count();

        $orders = Checkout::all();
        $this->orderCount = $orders->count();
        $this->pendingCount = $orders->where('status', CheckoutStatus::ORDERED)->count();
        $this->processedCount = $orders->where('status', CheckoutStatus::PROCESSED)->count();
        $this->deliveredCount = $orders->where('status', CheckoutStatus::DELIVERED)->count();
        $this->completedCount = $orders->where('status', CheckoutStatus::COMPLETED)->count();
        $this->cancelledCount = $orders->where('status', CheckoutStatus::CANCELLED)->count();
        // add more like pending order(ordered), processed, delivered & completed


        $this->totalSales = CheckoutItem::whereHas('checkout', function($q) {
            $q->where('status', CheckoutStatus::COMPLETED);
        })->sum('subtotal');
    }

    public function render()
    {
        return view('livewire.admin.dashboard');
    }
}
