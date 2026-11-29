<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'electronics' => 'Electronics',
            'computers' => 'Computers & Laptops',
            'phones' => 'Phones & Tablets',
            'networking' => 'Networking',
            'storage' => 'Storage',
            'components' => 'Computer Components',
            'office' => 'Office Equipment',
            'home-kitchen' => 'Home & Kitchen',
            'gaming' => 'Gaming',
            'security' => 'Security Equipment',
        ];

        $categoryIds = [];
        foreach ($categories as $slug => $name) {
            $categoryIds[$slug] = Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name]
            )->id;
        }

        $branches = [
            Branch::firstOrCreate(
                ['slug' => 'cairo-main'],
                ['name' => 'Cairo Main', 'location' => 'Downtown']
            ),
            Branch::firstOrCreate(
                ['slug' => 'alex-port'],
                ['name' => 'Alexandria Port', 'location' => 'Corniche']
            ),
        ];

        $products = [
            ['electronics', '4K Smart Television', 599.99],
            ['electronics', 'Bluetooth Bookshelf Speakers', 129.99],
            ['electronics', 'Noise-Canceling Headphones', 189.99],
            ['electronics', '4K Action Camera', 249.99],
            ['electronics', 'Fitness Smartwatch', 99.99],
            ['computers', '14-Inch Ultrabook Laptop', 899.99],
            ['computers', 'Performance Gaming Laptop', 1499.99],
            ['computers', 'Compact Mini PC', 429.99],
            ['computers', 'All-in-One Desktop Computer', 1099.99],
            ['computers', 'Student Chromebook', 329.99],
            ['phones', 'Android Smartphone 128GB', 499.99],
            ['phones', '5G Smartphone 256GB', 749.99],
            ['phones', 'Rugged Outdoor Smartphone', 389.99],
            ['phones', '10-Inch Android Tablet', 279.99],
            ['phones', 'Kids Learning Tablet', 149.99],
            ['networking', 'Wi-Fi 6 Dual-Band Router', 119.99],
            ['networking', 'Mesh Wi-Fi System 2-Pack', 199.99],
            ['networking', '8-Port Gigabit Ethernet Switch', 49.99],
            ['networking', 'USB Wi-Fi 6 Adapter', 29.99],
            ['networking', 'Ceiling-Mount Wireless Access Point', 139.99],
            ['storage', '1TB Portable Solid State Drive', 109.99],
            ['storage', '2TB NVMe Internal SSD', 159.99],
            ['storage', '4TB External Hard Drive', 119.99],
            ['storage', '128GB USB Flash Drive', 14.99],
            ['storage', '8TB Network Attached Storage Drive', 219.99],
            ['components', 'GeForce-Class Graphics Card', 549.99],
            ['components', '32GB DDR5 Memory Kit', 109.99],
            ['components', '750W Modular Power Supply', 119.99],
            ['components', 'Mid-Tower PC Case', 89.99],
            ['components', 'Dual-Fan CPU Air Cooler', 54.99],
            ['office', 'Wireless All-in-One Printer', 179.99],
            ['office', 'Duplex Document Scanner', 229.99],
            ['office', 'Ergonomic Mesh Office Chair', 249.99],
            ['office', 'Height-Adjustable Standing Desk', 399.99],
            ['office', '1080p USB Conference Webcam', 79.99],
            ['home-kitchen', 'Digital Air Fryer 5L', 89.99],
            ['home-kitchen', 'Automatic Espresso Machine', 349.99],
            ['home-kitchen', 'Smart Robot Vacuum Cleaner', 299.99],
            ['home-kitchen', 'Multi-Speed Countertop Blender', 69.99],
            ['home-kitchen', 'Stainless Steel Electric Kettle', 39.99],
            ['gaming', 'Wireless Gaming Controller', 59.99],
            ['gaming', 'Surround Sound Gaming Headset', 89.99],
            ['gaming', 'RGB Mechanical Gaming Keyboard', 109.99],
            ['gaming', 'Programmable Gaming Mouse', 49.99],
            ['gaming', '27-Inch QHD Gaming Monitor', 329.99],
            ['security', 'Outdoor 2K IP Security Camera', 99.99],
            ['security', 'Keypad Smart Door Lock', 159.99],
            ['security', 'Wi-Fi Video Doorbell', 129.99],
            ['security', 'Wireless Motion Sensor', 34.99],
            ['security', 'Smart Home Alarm Hub', 199.99],
        ];

        foreach ($products as $index => [$category, $name, $price]) {
            $sku = sprintf('SEED-%s-%03d', strtoupper(substr($category, 0, 4)), $index + 1);
            $product = Product::firstOrCreate(
                ['sku' => $sku],
                [
                    'category_id' => $categoryIds[$category],
                    'name' => $name,
                    'description' => $name.' offers dependable performance and practical features for everyday use.',
                    'price' => $price,
                ]
            );

            $product->branches()->syncWithoutDetaching([
                $branches[0]->id => [
                    'stock_level' => random_int(10, 100),
                    'low_stock_threshold' => 10,
                ],
                $branches[1]->id => [
                    'stock_level' => random_int(5, 75),
                    'low_stock_threshold' => 10,
                ],
            ]);
        }

        $this->call(ProductImageSeeder::class);
    }
}
