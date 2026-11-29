<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\CartService;
use App\Services\WishlistService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;

class WishlistPage extends Component
{
    public ?int $addedProductId = null;

    #[On('wishlist-updated')]
    public function refresh() {}

    public function removeFromWishlist($productId, WishlistService $service)
    {
        $service->toggle($productId);
    }

    public function addToCart($productId, CartService $cart): void
    {
        $this->addedProductId = (int) $productId;
        $cart->add($this->addedProductId);
        $this->dispatch('cart-updated');
    }

    #[Layout('layouts.app')]
    public function render(WishlistService $service)
    {
        return view('livewire.wishlist-page', [
            'wishlist' => $service->getWishlistItems()
        ]);
    }
}