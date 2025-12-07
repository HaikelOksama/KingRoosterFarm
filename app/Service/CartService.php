<?php
namespace App\Service;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class CartService {

    public static function getCartProductCount() {
        $cart = Cart::where('user_id', auth()->id())->withCount('cartProduct');
    }

    public static function addToCart(Product $product, int $qty) {
        if(!Auth::check()) abort(402);

        $cart = Auth::user()->cart()->firstOrCreate(['user_id' => Auth::id()]);
        
        $item = $cart->cartProduct()->where('product_id', $product->id)->first();

        if ($item) {
            $item->qty += $qty;
            $item->save();
        } else {
            $cart->cartProduct()->create([
                'product_id' => $product->id,
                'qty' => $qty
            ]);
        }

        return $cart->load('cartProduct');
    }
}