<?php

namespace Tests\Feature;

use App\Livewire\WishlistPage;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Database\Seeders\ProductImageSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class WishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_wishlist_renders_catalog_style_product_card_with_photo(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'name' => 'Test Laptop',
            'description' => 'Test Laptop offers dependable performance for daily use.',
        ]);
        ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/market-laptop.jpg',
            'sort_order' => 0,
        ]);
        $user->wishlist()->attach($product->id);

        $this->actingAs($user);

        Livewire::test(WishlistPage::class)
            ->assertSee('Test Laptop')
            ->assertSee('wishlist-image')
            ->assertSee('market-laptop.jpg')
            ->assertSee('Test Laptop offers dependable performance');
    }

    public function test_product_image_seeder_is_idempotent_and_preserves_existing_images(): void
    {
        $category = Category::factory()->create(['slug' => 'computers']);
        $product = Product::factory()->create(['category_id' => $category->id]);

        $this->seed(ProductImageSeeder::class);
        $this->seed(ProductImageSeeder::class);

        $this->assertDatabaseCount('product_images', 1);
        $this->assertDatabaseHas('product_images', [
            'product_id' => $product->id,
            'path' => 'products/market-laptop.jpg',
        ]);
    }
}
