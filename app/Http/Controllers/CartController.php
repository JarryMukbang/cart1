<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartService $cart
    ) {}

    public function index()
    {
        return view('cart.index', [
            'cartItems' => $this->cart->getCartWithProducts(),
            'total' => $this->cart->getTotal()
        ]);
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);
        $this->cart->addItem($productId, $quantity);

        return redirect()->back()->with('success', 'Product added to cart!');
    }

    public function update(Request $request, Product $product)
    {
        $quantity = $request->input('quantity');
        $this->cart->updateItem($product->id, $quantity);

        return redirect()->back()->with('success', 'Cart updated!');
    }

    public function remove(Product $product)
    {
        $this->cart->removeItem($product->id);
        return redirect()->back()->with('success', 'Product removed from cart!');
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->back()->with('success', 'Cart cleared!');
    }
}