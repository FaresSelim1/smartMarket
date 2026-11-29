<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class ProductImageSeeder extends Seeder
{
    private const CATEGORY_IMAGES = [
        'electronics' => 'market-television.jpg',
        'computers' => 'market-laptop.jpg',
        'phones' => 'market-phone.jpg',
        'networking' => 'market-networking.jpg',
        'storage' => 'market-storage.jpg',
        'components' => 'market-components.jpg',
        'office' => 'market-office.jpg',
        'home-kitchen' => 'market-home-kitchen.jpg',
        'gaming' => 'market-gaming.jpg',
        'security' => 'market-security-camera.jpg',
        'accessories' => 'market-headphones.jpg',
    ];

    public function run(): void
    {
        $disk = Storage::disk('public');

        foreach (Product::with(['category', 'images'])->get() as $product) {
            if ($product->images->isNotEmpty()) {
                continue;
            }

            $filename = $this->imageFor($product);
            if (!$filename) {
                continue;
            }

            $path = 'products/'.$filename;
            if (!$disk->exists($path)) {
                throw new RuntimeException("Seed product image is missing: {$path}");
            }

            ProductImage::create([
                'product_id' => $product->id,
                'path' => $path,
                'sort_order' => 0,
            ]);
        }
    }

    private function imageFor(Product $product): ?string
    {
        $name = Str::lower($product->name);

        if (Str::contains($name, ['headphone', 'headset', 'speaker'])) {
            return self::CATEGORY_IMAGES['accessories'];
        }

        if (Str::contains($name, ['laptop', 'matebook', 'chromebook'])) {
            return self::CATEGORY_IMAGES['computers'];
        }

        if (Str::contains($name, ['smartphone', 'phone', 'tablet', 'smartwatch'])) {
            return self::CATEGORY_IMAGES['phones'];
        }

        if (Str::contains($name, ['camera', 'doorbell'])) {
            return self::CATEGORY_IMAGES['security'];
        }

        return self::CATEGORY_IMAGES[$product->category?->slug] ?? null;
    }
}
