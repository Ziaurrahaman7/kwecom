<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $img = fn (string $seed, int $w = 900, int $h = 1125) => "https://picsum.photos/seed/{$seed}/{$w}/{$h}";

        $categoryIds = Category::pluck('id', 'slug');

        $products = [
            [
                'slug' => 'wool-blend-overcoat', 'name' => 'Wool-Blend Overcoat', 'category' => 'women',
                'price' => 8500, 'old_price' => 11000, 'rating' => 4.8, 'reviews_count' => 126, 'badge' => 'Sale',
                'image' => $img('aurelia-1'), 'image_hover' => $img('aurelia-1b'),
                'gallery' => [$img('aurelia-1', 1000, 1250), $img('aurelia-1b', 1000, 1250), $img('aurelia-1c', 1000, 1250), $img('aurelia-1d', 1000, 1250)],
                'description' => 'A timeless silhouette crafted from a premium wool blend. Tailored for structure yet soft to the touch, this overcoat layers effortlessly over knitwear for cooler days.',
                'colors' => ['Camel', 'Charcoal', 'Black'], 'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'sku' => 'AUR-WBC-101', 'stock' => 14,
            ],
            [
                'slug' => 'silk-slip-midi-dress', 'name' => 'Silk Slip Midi Dress', 'category' => 'women',
                'price' => 4200, 'old_price' => null, 'rating' => 4.6, 'reviews_count' => 84, 'badge' => 'New',
                'image' => $img('aurelia-2'), 'image_hover' => $img('aurelia-2b'),
                'gallery' => [$img('aurelia-2', 1000, 1250), $img('aurelia-2b', 1000, 1250), $img('aurelia-2c', 1000, 1250), $img('aurelia-2d', 1000, 1250)],
                'description' => 'Cut on the bias for a fluid, flattering drape, this midi dress in mulberry silk transitions effortlessly from day to evening.',
                'colors' => ['Champagne', 'Rosewood', 'Black'], 'sizes' => ['XS', 'S', 'M', 'L'],
                'sku' => 'AUR-SSD-102', 'stock' => 22,
            ],
            [
                'slug' => 'tailored-linen-trouser', 'name' => 'Tailored Linen Trouser', 'category' => 'women',
                'price' => 3200, 'old_price' => null, 'rating' => 4.5, 'reviews_count' => 57, 'badge' => null,
                'image' => $img('aurelia-3'), 'image_hover' => $img('aurelia-3b'),
                'gallery' => [$img('aurelia-3', 1000, 1250), $img('aurelia-3b', 1000, 1250), $img('aurelia-3c', 1000, 1250)],
                'description' => 'High-waisted and wide-legged, these linen trousers are woven for breathability and finished with a fluid drape.',
                'colors' => ['Stone', 'Ink', 'Ivory'], 'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'sku' => 'AUR-TLT-103', 'stock' => 31,
            ],
            [
                'slug' => 'ribbed-knit-cardigan', 'name' => 'Ribbed Knit Cardigan', 'category' => 'women',
                'price' => 3800, 'old_price' => 4500, 'rating' => 4.7, 'reviews_count' => 98, 'badge' => 'Sale',
                'image' => $img('aurelia-4'), 'image_hover' => $img('aurelia-4b'),
                'gallery' => [$img('aurelia-4', 1000, 1250), $img('aurelia-4b', 1000, 1250), $img('aurelia-4c', 1000, 1250)],
                'description' => 'An oversized cardigan in a fine rib knit, designed to be worn open with a belt or buttoned for a polished look.',
                'colors' => ['Oatmeal', 'Forest', 'Black'], 'sizes' => ['S', 'M', 'L'],
                'sku' => 'AUR-RKC-104', 'stock' => 18,
            ],
            [
                'slug' => 'merino-crewneck-sweater', 'name' => 'Merino Crewneck Sweater', 'category' => 'men',
                'price' => 3600, 'old_price' => null, 'rating' => 4.9, 'reviews_count' => 143, 'badge' => 'New',
                'image' => $img('aurelia-5'), 'image_hover' => $img('aurelia-5b'),
                'gallery' => [$img('aurelia-5', 1000, 1250), $img('aurelia-5b', 1000, 1250), $img('aurelia-5c', 1000, 1250), $img('aurelia-5d', 1000, 1250)],
                'description' => 'Fine-gauge merino wool knitted into a classic crewneck. Naturally breathable and temperature-regulating for year-round wear.',
                'colors' => ['Navy', 'Grey Marl', 'Bottle Green'], 'sizes' => ['S', 'M', 'L', 'XL', 'XXL'],
                'sku' => 'AUR-MCS-105', 'stock' => 26,
            ],
            [
                'slug' => 'oxford-cotton-shirt', 'name' => 'Oxford Cotton Shirt', 'category' => 'men',
                'price' => 2400, 'old_price' => null, 'rating' => 4.4, 'reviews_count' => 71, 'badge' => null,
                'image' => $img('aurelia-6'), 'image_hover' => $img('aurelia-6b'),
                'gallery' => [$img('aurelia-6', 1000, 1250), $img('aurelia-6b', 1000, 1250), $img('aurelia-6c', 1000, 1250)],
                'description' => 'A wardrobe staple woven from brushed cotton oxford, tailored with a clean point collar and mother-of-pearl buttons.',
                'colors' => ['White', 'Sky Blue', 'Stripe'], 'sizes' => ['S', 'M', 'L', 'XL'],
                'sku' => 'AUR-OCS-106', 'stock' => 40,
            ],
            [
                'slug' => 'straight-fit-denim', 'name' => 'Straight Fit Denim', 'category' => 'men',
                'price' => 3400, 'old_price' => 3900, 'rating' => 4.6, 'reviews_count' => 112, 'badge' => 'Sale',
                'image' => $img('aurelia-7'), 'image_hover' => $img('aurelia-7b'),
                'gallery' => [$img('aurelia-7', 1000, 1250), $img('aurelia-7b', 1000, 1250), $img('aurelia-7c', 1000, 1250)],
                'description' => 'Rigid selvedge denim cut in a straight fit, built to soften and mould to shape with every wear.',
                'colors' => ['Indigo', 'Black', 'Washed Grey'], 'sizes' => ['30', '32', '34', '36', '38'],
                'sku' => 'AUR-SFD-107', 'stock' => 19,
            ],
            [
                'slug' => 'quilted-field-jacket', 'name' => 'Quilted Field Jacket', 'category' => 'men',
                'price' => 6200, 'old_price' => null, 'rating' => 4.8, 'reviews_count' => 65, 'badge' => 'New',
                'image' => $img('aurelia-8'), 'image_hover' => $img('aurelia-8b'),
                'gallery' => [$img('aurelia-8', 1000, 1250), $img('aurelia-8b', 1000, 1250), $img('aurelia-8c', 1000, 1250)],
                'description' => 'A lightweight quilted jacket with a water-resistant shell, cut for a relaxed, layerable fit.',
                'colors' => ['Olive', 'Black'], 'sizes' => ['S', 'M', 'L', 'XL'],
                'sku' => 'AUR-QFJ-108', 'stock' => 12,
            ],
            [
                'slug' => 'leather-tote-bag', 'name' => 'Leather Tote Bag', 'category' => 'accessories',
                'price' => 5400, 'old_price' => null, 'rating' => 4.9, 'reviews_count' => 201, 'badge' => 'New',
                'image' => $img('aurelia-9'), 'image_hover' => $img('aurelia-9b'),
                'gallery' => [$img('aurelia-9', 1000, 1250), $img('aurelia-9b', 1000, 1250), $img('aurelia-9c', 1000, 1250)],
                'description' => 'Full-grain leather tote with an interior zip pocket, hand-finished edges and reinforced handles.',
                'colors' => ['Cognac', 'Black', 'Taupe'], 'sizes' => ['One Size'],
                'sku' => 'AUR-LTB-109', 'stock' => 9,
            ],
            [
                'slug' => 'minimalist-leather-belt', 'name' => 'Minimalist Leather Belt', 'category' => 'accessories',
                'price' => 1450, 'old_price' => 1800, 'rating' => 4.5, 'reviews_count' => 48, 'badge' => 'Sale',
                'image' => $img('aurelia-10'), 'image_hover' => $img('aurelia-10b'),
                'gallery' => [$img('aurelia-10', 1000, 1250), $img('aurelia-10b', 1000, 1250)],
                'description' => 'A slim leather belt with a brushed brass buckle, designed to pair with both tailored and casual fits.',
                'colors' => ['Black', 'Brown'], 'sizes' => ['S', 'M', 'L'],
                'sku' => 'AUR-MLB-110', 'stock' => 35,
            ],
            [
                'slug' => 'cashmere-scarf', 'name' => 'Cashmere Scarf', 'category' => 'accessories',
                'price' => 2900, 'old_price' => null, 'rating' => 4.7, 'reviews_count' => 39, 'badge' => null,
                'image' => $img('aurelia-11'), 'image_hover' => $img('aurelia-11b'),
                'gallery' => [$img('aurelia-11', 1000, 1250), $img('aurelia-11b', 1000, 1250)],
                'description' => 'Woven from 100% pure cashmere for exceptional softness and warmth, finished with fringed edges.',
                'colors' => ['Camel', 'Grey', 'Burgundy'], 'sizes' => ['One Size'],
                'sku' => 'AUR-CSF-111', 'stock' => 27,
            ],
            [
                'slug' => 'structured-blazer', 'name' => 'Structured Blazer', 'category' => 'women',
                'price' => 6800, 'old_price' => null, 'rating' => 4.6, 'reviews_count' => 73, 'badge' => null,
                'image' => $img('aurelia-12'), 'image_hover' => $img('aurelia-12b'),
                'gallery' => [$img('aurelia-12', 1000, 1250), $img('aurelia-12b', 1000, 1250), $img('aurelia-12c', 1000, 1250)],
                'description' => 'A sharply tailored blazer with a nipped waist and structured shoulders, built on a lightweight canvas.',
                'colors' => ['Black', 'Pinstripe'], 'sizes' => ['XS', 'S', 'M', 'L'],
                'sku' => 'AUR-STB-112', 'stock' => 16,
            ],
            [
                'slug' => 'suede-chelsea-boots', 'name' => 'Suede Chelsea Boots', 'category' => 'men',
                'price' => 5900, 'old_price' => 6900, 'rating' => 4.8, 'reviews_count' => 156, 'badge' => 'Sale',
                'image' => $img('aurelia-13'), 'image_hover' => $img('aurelia-13b'),
                'gallery' => [$img('aurelia-13', 1000, 1250), $img('aurelia-13b', 1000, 1250), $img('aurelia-13c', 1000, 1250)],
                'description' => 'Handcrafted suede Chelsea boots with an elasticated gusset and a durable leather sole.',
                'colors' => ['Sand', 'Grey', 'Black'], 'sizes' => ['40', '41', '42', '43', '44', '45'],
                'sku' => 'AUR-SCB-113', 'stock' => 21,
            ],
            [
                'slug' => 'gold-hoop-earrings', 'name' => 'Gold Hoop Earrings', 'category' => 'accessories',
                'price' => 1800, 'old_price' => null, 'rating' => 4.9, 'reviews_count' => 92, 'badge' => 'New',
                'image' => $img('aurelia-14'), 'image_hover' => $img('aurelia-14b'),
                'gallery' => [$img('aurelia-14', 1000, 1250), $img('aurelia-14b', 1000, 1250)],
                'description' => '18k gold-plated hoops with a polished finish, lightweight enough for everyday wear.',
                'colors' => ['Gold', 'Silver'], 'sizes' => ['One Size'],
                'sku' => 'AUR-GHE-114', 'stock' => 44,
            ],
            [
                'slug' => 'pleated-midi-skirt', 'name' => 'Pleated Midi Skirt', 'category' => 'women',
                'price' => 3100, 'old_price' => null, 'rating' => 4.4, 'reviews_count' => 33, 'badge' => null,
                'image' => $img('aurelia-15'), 'image_hover' => $img('aurelia-15b'),
                'gallery' => [$img('aurelia-15', 1000, 1250), $img('aurelia-15b', 1000, 1250)],
                'description' => 'A fluid, sun-pleated midi skirt in a lightweight crepe that moves beautifully with every step.',
                'colors' => ['Blush', 'Black', 'Emerald'], 'sizes' => ['XS', 'S', 'M', 'L'],
                'sku' => 'AUR-PMS-115', 'stock' => 24,
            ],
            [
                'slug' => 'linen-blend-blazer-set', 'name' => 'Linen-Blend Shirt Jacket', 'category' => 'men',
                'price' => 4100, 'old_price' => null, 'rating' => 4.5, 'reviews_count' => 29, 'badge' => 'New',
                'image' => $img('aurelia-16'), 'image_hover' => $img('aurelia-16b'),
                'gallery' => [$img('aurelia-16', 1000, 1250), $img('aurelia-16b', 1000, 1250)],
                'description' => 'An overshirt cut from a breathable linen blend, layered easily as a light jacket in transitional weather.',
                'colors' => ['Sand', 'Sage'], 'sizes' => ['S', 'M', 'L', 'XL'],
                'sku' => 'AUR-LBS-116', 'stock' => 17,
            ],
        ];

        foreach ($products as $product) {
            $category = $product['category'];
            unset($product['category']);
            $product['category_id'] = $categoryIds[$category];

            Product::updateOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
