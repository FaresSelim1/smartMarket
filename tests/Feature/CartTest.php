<?php

namespace Tests\Feature;

use App\Livewire\Storefront;
use App\Livewire\ShoppingCart;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Livewire\Livewire;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_add_a_product_to_the_cart(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['price' => 25.00]);

        $this->actingAs($user);

        app(CartService::class)->add($product->id);

        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 25.00,
        ]);
    }

    public function test_guest_can_add_a_product_to_the_session_cart(): void
    {
        $product = Product::factory()->create(['price' => 25.00]);

        Livewire::test(Storefront::class)
            ->call('addToCart', $product->id);

        $cart = app(CartService::class);
        $this->assertSame(1, $cart->getCount());
        $this->assertSame($product->id, $cart->getItems()->first()['product_id']);
        $this->assertDatabaseCount('cart_items', 0);
    }

    public function test_guest_can_adjust_cart_quantity(): void
    {
        $product = Product::factory()->create();
        $cart = app(CartService::class);
        $cart->add($product->id);

        Livewire::test(ShoppingCart::class)
            ->call('increaseQuantity', $product->id);
        $this->assertSame(2, $cart->getItems()->first()['quantity']);

        Livewire::test(ShoppingCart::class)
            ->call('decreaseQuantity', $product->id);
        $this->assertSame(1, $cart->getItems()->first()['quantity']);
    }

    public function test_authenticated_user_can_adjust_cart_quantity(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create();
        $this->actingAs($user);

        app(CartService::class)->add($product->id);

        Livewire::test(ShoppingCart::class)
            ->call('increaseQuantity', $product->id);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        Livewire::test(ShoppingCart::class)
            ->call('decreaseQuantity', $product->id);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);
    }

    public function test_add_confirmation_only_appears_for_the_selected_product(): void
    {
        Cache::flush();
        $firstProduct = Product::factory()->create();
        Product::factory()->create();

        $component = Livewire::test(Storefront::class)
            ->call('addToCart', $firstProduct->id);

        $this->assertSame(1, substr_count($component->html(), 'Added to cart'));
    }

    public function test_guest_cart_is_merged_after_login_and_checkout_returns_to_cart(): void
    {
        $product = Product::factory()->create(['price' => 25.00]);
        $user = User::factory()->create(['password' => 'password']);

        app(CartService::class)->add($product->id, 2);

        Livewire::test(ShoppingCart::class)
            ->call('checkout')
            ->assertRedirect(route('login'));

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('cart'));
        $this->assertDatabaseCount('cart_items', 1);
        $this->assertDatabaseHas('cart_items', [
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 25.00,
        ]);
    }
}
