<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin User (matching Aya Moukit in dashboard reference)
        $admin = User::firstOrCreate(
            ['email' => 'admin@fzaccessories.com'],
            [
                'name' => 'Aya Moukit',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );

        // 2. Create Categories
        $categories = [
            [
                'name' => 'مجوهرات',
                'slug' => 'jewelry',
                'icon' => 'fa-gem',
                'image' => '/images/products/butterfly-necklace.svg',
            ],
            [
                'name' => 'حقائب',
                'slug' => 'bags',
                'icon' => 'fa-bag-shopping',
                'image' => '/images/products/pink-handbag.svg',
            ],
            [
                'name' => 'ساعات',
                'slug' => 'watches',
                'icon' => 'fa-clock',
                'image' => '/images/products/elegant-watch.svg',
            ],
            [
                'name' => 'نظارات شمسية',
                'slug' => 'sunglasses',
                'icon' => 'fa-glasses',
                'image' => '/images/products/sunglasses.svg',
            ],
            [
                'name' => 'إكسسوارات أخرى',
                'slug' => 'other-accessories',
                'icon' => 'fa-wand-magic-sparkles',
                'image' => '/images/products/gold-bracelet.svg',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $catData) {
            $cat = Category::updateOrCreate(['slug' => $catData['slug']], $catData);
            $categoryMap[$catData['slug']] = $cat->id;
        }

        // 3. Create Products (Exact products from prompt & reference image)
        $products = [
            [
                'category_id' => $categoryMap['jewelry'],
                'name' => 'سوار فراشة',
                'slug' => 'butterfly-bracelet',
                'description' => 'سوار فراشة أنيق بتصميم عصري راقٍ، مطلي بالذهب ومرصع بحبيبات الكريستال اللامعة. خفيف على المعصم ومناسب للإطلالات اليومية والمناسبات.',
                'price' => 80.00,
                'old_price' => 110.00,
                'image' => '/images/products/butterfly-bracelet.svg',
                'images' => ['/images/products/butterfly-bracelet.svg', '/images/products/butterfly-necklace.svg'],
                'stock' => 15,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.9,
                'reviews_count' => 19,
            ],
            [
                'category_id' => $categoryMap['jewelry'],
                'name' => 'قلادة قلب',
                'slug' => 'heart-necklace',
                'description' => 'قلادة القلب الرومانسية المطلية بالذهب عيار 18 مع حجر الكوارتز الوردي الفاخر، صممت لتمنحك إشراقة ساحرة وأناقة لا مثيل لها.',
                'price' => 70.00,
                'old_price' => 95.00,
                'image' => '/images/products/heart-necklace.svg',
                'images' => ['/images/products/heart-necklace.svg', '/images/products/butterfly-necklace.svg'],
                'stock' => 18,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.9,
                'reviews_count' => 18,
            ],
            [
                'category_id' => $categoryMap['watches'],
                'name' => 'ساعة أنيقة',
                'slug' => 'elegant-watch',
                'description' => 'ساعة نسائية فاخرة باللون الذهب الوردي بتصميم كلاسيكي عصري، ميناء أبيض مرصع بكريستالات براقة ومقاومة للماء، تزيدك تألقاً في كل لحظة.',
                'price' => 220.00,
                'old_price' => 280.00,
                'image' => '/images/products/elegant-watch.svg',
                'images' => ['/images/products/elegant-watch.svg'],
                'stock' => 10,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 5.0,
                'reviews_count' => 24,
            ],
            [
                'category_id' => $categoryMap['bags'],
                'name' => 'حقيبة يد وردية',
                'slug' => 'pink-handbag',
                'description' => 'حقيبة يد فاخرة بلون وردي باستيل جذاب مع قفل ذهبي مميز ونقشة مبطنة أنيقة، مزودة بحزام كتف قابل للتعديل ومساحة واسعة لمستلزماتك اليومية.',
                'price' => 250.00,
                'old_price' => 320.00,
                'image' => '/images/products/pink-handbag.svg',
                'images' => ['/images/products/pink-handbag.svg'],
                'stock' => 8,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.9,
                'reviews_count' => 15,
            ],
            [
                'category_id' => $categoryMap['jewelry'],
                'name' => 'خاتم وردة',
                'slug' => 'rose-ring',
                'description' => 'خاتم نسائي ساحر على شكل بتلات الورد المتفتحة باللون الوردي والأطراف الذهبية، مرصع بفص ألماسي لامع في المنتصف وقابل لتعديل المقاس.',
                'price' => 70.00,
                'old_price' => 95.00,
                'image' => '/images/products/rose-ring.svg',
                'images' => ['/images/products/rose-ring.svg'],
                'stock' => 22,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.8,
                'reviews_count' => 16,
            ],
            [
                'category_id' => $categoryMap['jewelry'],
                'name' => 'أقراط لؤلؤ',
                'slug' => 'pearl-earrings',
                'description' => 'أقراط متدلية من اللؤلؤ الطبيعي العاجي اللامع مع قاعدة ذهبية على شكل تاج مرصع بالكريستال، تعطي لمسة من الرقي الملكي والفخامة.',
                'price' => 60.00,
                'old_price' => 85.00,
                'image' => '/images/products/pearl-earrings.svg',
                'images' => ['/images/products/pearl-earrings.svg'],
                'stock' => 20,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.9,
                'reviews_count' => 21,
            ],
            [
                'category_id' => $categoryMap['sunglasses'],
                'name' => 'نظارة شمسية',
                'slug' => 'sunglasses',
                'description' => 'نظارة شمسية عصرية بإطار ذهبي فاخر وعدسات متدرجة بنية مع حماية 100% من الأشعة فوق البنفسجية UV400، تضفي هيبة وأناقة لافتة.',
                'price' => 90.00,
                'old_price' => 130.00,
                'image' => '/images/products/sunglasses.svg',
                'images' => ['/images/products/sunglasses.svg'],
                'stock' => 12,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.8,
                'reviews_count' => 14,
            ],
            [
                'category_id' => $categoryMap['jewelry'],
                'name' => 'سوار ذهبي',
                'slug' => 'gold-bracelet',
                'description' => 'سوار ذهبي بحلقات بيضاوية ودلايات ساحرة متنوعة تشمل قلباً ومفتاحاً وميدالية FZ، مصنوع من الستانلس ستيل المقاوم للصدأ ومطلي بالذهب عالي الجودة.',
                'price' => 80.00,
                'old_price' => 100.00,
                'image' => '/images/products/gold-bracelet.svg',
                'images' => ['/images/products/gold-bracelet.svg'],
                'stock' => 14,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.7,
                'reviews_count' => 9,
            ],
            [
                'category_id' => $categoryMap['jewelry'],
                'name' => 'قلادة فراشة',
                'slug' => 'butterfly-necklace',
                'description' => 'قلادة أنيقة بتصميم فراشة مميزة، مصنوعة من الستانلس ستيل مع طلاء ذهبي عالي الجودة. مناسبة لجميع الإطلالات ومقاومة لتغير اللون.',
                'price' => 80.00,
                'old_price' => 110.00,
                'image' => '/images/products/butterfly-necklace.svg',
                'images' => [
                    '/images/products/butterfly-necklace.svg',
                    '/images/products/butterfly-bracelet.svg',
                    '/images/products/heart-necklace.svg'
                ],
                'stock' => 15,
                'is_active' => true,
                'is_featured' => true,
                'rating' => 4.8,
                'reviews_count' => 12,
            ],
        ];

        $productModels = [];
        foreach ($products as $pData) {
            $p = Product::updateOrCreate(['slug' => $pData['slug']], $pData);
            $productModels[$pData['slug']] = $p;
        }

        // 4. Create Sample Orders (matching the screenshot)
        $ordersData = [
            [
                'order_number' => '#001',
                'customer_name' => 'Aya Moukit',
                'phone' => '0612345678',
                'email' => 'aya.moukit@gmail.com',
                'city' => 'الرباط',
                'address' => 'شارع الحسن الثاني، رقم 12، شقة 4',
                'note' => 'يرجى الاتصال قبل التوصيل بنصف ساعة',
                'subtotal' => 80.00,
                'delivery_fee' => 20.00,
                'total' => 100.00,
                'status' => 'قيد المعالجة',
                'created_at' => now()->subDays(14),
                'items' => [
                    [
                        'product' => $productModels['butterfly-necklace'] ?? null,
                        'name' => 'قلادة فراشة',
                        'quantity' => 1,
                        'price' => 80.00,
                        'subtotal' => 80.00,
                        'image' => '/images/products/butterfly-necklace.svg',
                    ]
                ]
            ],
            [
                'order_number' => '#002',
                'customer_name' => 'فاطمة الزهراء العلمي',
                'phone' => '0698765432',
                'email' => 'fatima.zahra@yahoo.fr',
                'city' => 'الدار البيضاء',
                'address' => 'حي المعاريف، زنقة 5، عمارة الأمل',
                'note' => '',
                'subtotal' => 250.00,
                'delivery_fee' => 20.00,
                'total' => 270.00,
                'status' => 'تم التواصل',
                'created_at' => now()->subDays(15),
                'items' => [
                    [
                        'product' => $productModels['pink-handbag'] ?? null,
                        'name' => 'حقيبة يد وردية',
                        'quantity' => 1,
                        'price' => 250.00,
                        'subtotal' => 250.00,
                        'image' => '/images/products/pink-handbag.svg',
                    ]
                ]
            ],
            [
                'order_number' => '#003',
                'customer_name' => 'سلمى بناني',
                'phone' => '0655443322',
                'email' => 'salma.bennani@outlook.com',
                'city' => 'مراكش',
                'address' => 'جيليز، شارع محمد الخامس، إقامة النخيل',
                'note' => 'تغليف هدية إن أمكن',
                'subtotal' => 220.00,
                'delivery_fee' => 20.00,
                'total' => 240.00,
                'status' => 'مؤكد',
                'created_at' => now()->subDays(16),
                'items' => [
                    [
                        'product' => $productModels['elegant-watch'] ?? null,
                        'name' => 'ساعة أنيقة',
                        'quantity' => 1,
                        'price' => 220.00,
                        'subtotal' => 220.00,
                        'image' => '/images/products/elegant-watch.svg',
                    ]
                ]
            ],
            [
                'order_number' => '#004',
                'customer_name' => 'إيمان الطاهري',
                'phone' => '0611223344',
                'email' => 'imane.t@gmail.com',
                'city' => 'طنجة',
                'address' => 'بوخالف، إقامة الوفاء 2، عمارة ب رقم 8',
                'note' => '',
                'subtotal' => 70.00,
                'delivery_fee' => 20.00,
                'total' => 90.00,
                'status' => 'تم الشحن',
                'created_at' => now()->subDays(17),
                'items' => [
                    [
                        'product' => $productModels['heart-necklace'] ?? null,
                        'name' => 'قلادة قلب',
                        'quantity' => 1,
                        'price' => 70.00,
                        'subtotal' => 70.00,
                        'image' => '/images/products/heart-necklace.svg',
                    ]
                ]
            ],
        ];

        foreach ($ordersData as $oData) {
            $items = $oData['items'];
            unset($oData['items']);

            $order = Order::updateOrCreate(['order_number' => $oData['order_number']], $oData);
            
            // Delete old items if re-seeding
            $order->items()->delete();

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product'] ? $item['product']->id : null,
                    'product_name' => $item['name'],
                    'product_image' => $item['image'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }
        }
    }
}
