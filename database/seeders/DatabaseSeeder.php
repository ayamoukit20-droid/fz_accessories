<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * NOTE: Admin user is NOT seeded here for security reasons.
     * To create the production admin, run:
     *   php artisan admin:create
     */
    public function run(): void
    {
        // 1. Create Categories (safe to re-run — uses updateOrCreate)
        $categories = [
            ['name' => 'مجوهرات',           'slug' => 'jewelry',           'icon' => 'fa-gem',              'image' => '/images/products/butterfly-necklace.svg'],
            ['name' => 'حقائب',             'slug' => 'bags',              'icon' => 'fa-bag-shopping',     'image' => '/images/products/pink-handbag.svg'],
            ['name' => 'ساعات',             'slug' => 'watches',           'icon' => 'fa-clock',            'image' => '/images/products/elegant-watch.svg'],
            ['name' => 'نظارات شمسية',      'slug' => 'sunglasses',        'icon' => 'fa-glasses',          'image' => '/images/products/sunglasses.svg'],
            ['name' => 'إكسسوارات أخرى',   'slug' => 'other-accessories', 'icon' => 'fa-wand-magic-sparkles', 'image' => '/images/products/gold-bracelet.svg'],
        ];

        $categoryMap = [];
        foreach ($categories as $catData) {
            $cat = Category::updateOrCreate(['slug' => $catData['slug']], $catData);
            $categoryMap[$catData['slug']] = $cat->id;
        }

        // 2. Create Products (safe to re-run — uses updateOrCreate)
        $products = [
            [
                'category_id'   => $categoryMap['jewelry'],
                'name'          => 'سوار فراشة',
                'slug'          => 'butterfly-bracelet',
                'description'   => 'سوار فراشة أنيق بتصميم عصري راقٍ، مطلي بالذهب ومرصع بحبيبات الكريستال اللامعة.',
                'price'         => 80.00,
                'old_price'     => 110.00,
                'image'         => '/images/products/butterfly-bracelet.svg',
                'images'        => json_encode(['/images/products/butterfly-bracelet.svg', '/images/products/butterfly-necklace.svg']),
                'stock'         => 15,
                'is_active'     => true,
                'is_featured'   => true,
                'rating'        => 4.9,
                'reviews_count' => 19,
            ],
            [
                'category_id'   => $categoryMap['jewelry'],
                'name'          => 'قلادة قلب',
                'slug'          => 'heart-necklace',
                'description'   => 'قلادة القلب الرومانسية المطلية بالذهب عيار 18 مع حجر الكوارتز الوردي الفاخر.',
                'price'         => 70.00,
                'old_price'     => 95.00,
                'image'         => '/images/products/heart-necklace.svg',
                'images'        => json_encode(['/images/products/heart-necklace.svg']),
                'stock'         => 18,
                'is_active'     => true,
                'is_featured'   => true,
                'rating'        => 4.9,
                'reviews_count' => 18,
            ],
            [
                'category_id'   => $categoryMap['watches'],
                'name'          => 'ساعة أنيقة',
                'slug'          => 'elegant-watch',
                'description'   => 'ساعة يد فاخرة بإطار ذهبي وحزام جلدي ناعم، تجمع بين الأناقة والدقة.',
                'price'         => 220.00,
                'old_price'     => 280.00,
                'image'         => '/images/products/elegant-watch.svg',
                'images'        => json_encode(['/images/products/elegant-watch.svg']),
                'stock'         => 8,
                'is_active'     => true,
                'is_featured'   => true,
                'rating'        => 4.8,
                'reviews_count' => 24,
            ],
            [
                'category_id'   => $categoryMap['jewelry'],
                'name'          => 'سوار ذهبي',
                'slug'          => 'gold-bracelet',
                'description'   => 'سوار ذهبي كلاسيكي فاخر مناسب لجميع المناسبات.',
                'price'         => 150.00,
                'old_price'     => 190.00,
                'image'         => '/images/products/gold-bracelet.svg',
                'images'        => json_encode(['/images/products/gold-bracelet.svg']),
                'stock'         => 12,
                'is_active'     => true,
                'is_featured'   => false,
                'rating'        => 4.7,
                'reviews_count' => 15,
            ],
            [
                'category_id'   => $categoryMap['jewelry'],
                'name'          => 'قلادة فراشة',
                'slug'          => 'butterfly-necklace',
                'description'   => 'قلادة فراشة رقيقة بتصميم ظريف مناسب للإطلالات اليومية.',
                'price'         => 65.00,
                'old_price'     => null,
                'image'         => '/images/products/butterfly-necklace.svg',
                'images'        => json_encode(['/images/products/butterfly-necklace.svg']),
                'stock'         => 20,
                'is_active'     => true,
                'is_featured'   => false,
                'rating'        => 4.6,
                'reviews_count' => 10,
            ],
            [
                'category_id'   => $categoryMap['jewelry'],
                'name'          => 'أقراط لؤلؤ',
                'slug'          => 'pearl-earrings',
                'description'   => 'أقراط لؤلؤ طبيعية بإطار ذهبي، لمسة راقية لكل إطلالة.',
                'price'         => 90.00,
                'old_price'     => 120.00,
                'image'         => '/images/products/pearl-earrings.svg',
                'images'        => json_encode(['/images/products/pearl-earrings.svg']),
                'stock'         => 10,
                'is_active'     => true,
                'is_featured'   => true,
                'rating'        => 4.8,
                'reviews_count' => 14,
            ],
            [
                'category_id'   => $categoryMap['bags'],
                'name'          => 'حقيبة يد وردية',
                'slug'          => 'pink-handbag',
                'description'   => 'حقيبة يد وردية فاخرة بجلد صناعي عالي الجودة وتصميم عصري.',
                'price'         => 250.00,
                'old_price'     => 320.00,
                'image'         => '/images/products/pink-handbag.svg',
                'images'        => json_encode(['/images/products/pink-handbag.svg']),
                'stock'         => 6,
                'is_active'     => true,
                'is_featured'   => true,
                'rating'        => 4.9,
                'reviews_count' => 31,
            ],
            [
                'category_id'   => $categoryMap['jewelry'],
                'name'          => 'خاتم وردة',
                'slug'          => 'rose-ring',
                'description'   => 'خاتم وردة رومانسي مطلي بالذهب الوردي مع حجر كريم.',
                'price'         => 55.00,
                'old_price'     => null,
                'image'         => '/images/products/rose-ring.svg',
                'images'        => json_encode(['/images/products/rose-ring.svg']),
                'stock'         => 25,
                'is_active'     => true,
                'is_featured'   => false,
                'rating'        => 4.5,
                'reviews_count' => 8,
            ],
            [
                'category_id'   => $categoryMap['sunglasses'],
                'name'          => 'نظارات شمسية',
                'slug'          => 'sunglasses',
                'description'   => 'نظارات شمسية بتصميم عصري وحماية UV400 الكاملة.',
                'price'         => 120.00,
                'old_price'     => 160.00,
                'image'         => '/images/products/sunglasses.svg',
                'images'        => json_encode(['/images/products/sunglasses.svg']),
                'stock'         => 9,
                'is_active'     => true,
                'is_featured'   => false,
                'rating'        => 4.7,
                'reviews_count' => 12,
            ],
        ];

        foreach ($products as $productData) {
            Product::updateOrCreate(['slug' => $productData['slug']], $productData);
        }
    }
}
