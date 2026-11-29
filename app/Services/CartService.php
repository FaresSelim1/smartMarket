<?php

namespace App\Services;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

/**
 * Service handling shopping cart persistence logic.
 * Follows the "Service Layer" graduation project requirement.
 */
class CartService
{
    private const GUEST_CART_KEY = 'cart_items';

    /**
     * Add a product to the current user's cart or the guest session cart.
     */
    public function add(int $productId, int $quantity = 1): void
    {
        $product = Product::with('flashSales')->findOrFail($productId);

        if (!Auth::check()) {
            $items = session(self::GUEST_CART_KEY, []);
            $existingQuantity = (int) ($items[$productId]['quantity'] ?? 0);
            $items[$productId] = [
                'quantity' => $existingQuantity + $quantity,
                'price' => (float) $product->current_price,
            ];
            session()->put(self::GUEST_CART_KEY, $items);

            return;
        }

        $this->addToUserCart((int) Auth::id(), $product, $quantity);
    }

    /**
     * Move guest cart contents into the authenticated user's database cart.
     */
    public function mergeGuestCart(): void
    {
        $userId = Auth::id();
        if (!$userId) {
            return;
        }

        $items = session(self::GUEST_CART_KEY, []);
        if (empty($items)) {
            return;
        }

        DB::transaction(function () use ($items, $userId): void {
            foreach ($items as $productId => $item) {
                $product = Product::with('flashSales')->find($productId);
                $quantity = (int) ($item['quantity'] ?? 0);

                if ($product && $quantity > 0) {
                    $this->addToUserCart($userId, $product, $quantity);
                }
            }
        });

        session()->forget(self::GUEST_CART_KEY);
    }

    private function addToUserCart(int $userId, Product $product, int $quantity): void
    {
        $cartItem = CartItem::where('user_id', $userId)
                            ->where('product_id', $product->id)
                            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
            $cartItem->update(['price' => $product->current_price]);
        } else {
            CartItem::create([
                'user_id'    => $userId,
                'product_id' => $product->id,
                'quantity'   => $quantity,
                'price'      => $product->current_price,
            ]);
        }
    }

    public function updateQuantity(int $productId, int $quantity): void
    {
        $quantity = max(1, $quantity);
        $userId = Auth::id();

        if (!$userId) {
            $items = session(self::GUEST_CART_KEY, []);
            if (isset($items[$productId])) {
                $items[$productId]['quantity'] = $quantity;
                session()->put(self::GUEST_CART_KEY, $items);
            }

            return;
        }

        CartItem::where('user_id', $userId)
            ->where('product_id', $productId)
            ->update(['quantity' => $quantity]);
    }

    public function getItems(): Collection
    {
        $userId = Auth::id();
        if (!$userId) {
            $sessionItems = session(self::GUEST_CART_KEY, []);
            $products = Product::with('flashSales')
                ->whereIn('id', array_keys($sessionItems))
                ->get()
                ->keyBy('id');

            return collect($sessionItems)
                ->map(function ($item, $productId) use ($products) {
                    $product = $products->get($productId);
                    if (!$product) {
                        return null;
                    }

                    return [
                        'product_id' => $product->id,
                        'name'       => $product->name,
                        'quantity'   => (int) $item['quantity'],
                        'price'      => (float) $item['price'],
                    ];
                })
                ->filter()
                ->values();
        }

        return CartItem::query()
            ->where('user_id', $userId)
            ->with('product')
            ->get()
            ->map(fn ($item) => [
                'product_id' => $item->product_id,
                'name'       => $item->product?->name,
                'quantity'   => (int) $item->quantity,
                'price'      => (float) $item->price,
            ]);
    }

    public function getCount(): int
    {
        $userId = Auth::id();
        if ($userId) {
            return (int) CartItem::where('user_id', $userId)->sum('quantity');
        }

        return collect(session(self::GUEST_CART_KEY, []))
            ->sum(fn ($item) => (int) ($item['quantity'] ?? 0));
    }

    public function removeItem(int $productId): void
    {
        $userId = Auth::id();
        if (!$userId) {
            $items = session(self::GUEST_CART_KEY, []);
            unset($items[$productId]);
            session()->put(self::GUEST_CART_KEY, $items);

            return;
        }

        CartItem::where('user_id', $userId)
                ->where('product_id', $productId)
                ->delete();
    }

    public function clear(): void
    {
        $userId = Auth::id();
        if (!$userId) {
            session()->forget(self::GUEST_CART_KEY);

            return;
        }

        CartItem::where('user_id', $userId)->delete();
    }
}