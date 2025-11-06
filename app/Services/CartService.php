<?php

namespace App\Services;

use Illuminate\Session\SessionManager;
use App\Models\Product;

class CartService
{
    private const CART_KEY = 'shopping_cart';

    public function __construct(
        private SessionManager $session
    ) {}

    public function getItems(): array
    {
        return $this->session->get(self::CART_KEY, []);
    }

    public function addItem(int $productId, int $quantity = 1): void
    {
        $cart = $this->getItems();
        
        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        $this->session->put(self::CART_KEY, $cart);
    }

    public function updateItem(int $productId, int $quantity): void
    {
        $cart = $this->getItems();
        
        if ($quantity <= 0) {
            $this->removeItem($productId);
            return;
        }

        $cart[$productId] = $quantity;
        $this->session->put(self::CART_KEY, $cart);
    }

    public function removeItem(int $productId): void
    {
        $cart = $this->getItems();
        unset($cart[$productId]);
        $this->session->put(self::CART_KEY, $cart);
    }

    public function clear(): void
    {
        $this->session->forget(self::CART_KEY);
    }

    public function count(): int
    {
        return array_sum($this->getItems());
    }

    public function getCartWithProducts(): array
    {
        $items = $this->getItems();
        $products = Product::whereIn('id', array_keys($items))->get();
        
        $cart = [];
        foreach ($products as $product) {
            $cart[] = [
                'product' => $product,
                'quantity' => $items[$product->id],
                'subtotal' => $product->price * $items[$product->id]
            ];
        }
        
        return $cart;
    }

    public function getTotal(): float
    {
        return collect($this->getCartWithProducts())->sum('subtotal');
    }
}