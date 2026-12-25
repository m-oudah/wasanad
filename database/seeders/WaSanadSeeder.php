<?php

namespace Database\Seeders;

use App\Models\BasketItem;
use App\Models\BeneficiaryPool;
use App\Models\Category;
use App\Models\City;
use App\Models\CurrencyRate;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\ItemGovernorateStock;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrganizationBatch;
use App\Models\OrganizationCandidate;
use App\Models\PackagingType;
use App\Models\PickupPoint;
use App\Models\Setting;
use App\Models\SmsTemplate;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class WaSanadSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Settings
        Setting::setValue('show_orders_counter_globally', true, 'boolean', 'storefront');
        Setting::setValue('otp_ttl_minutes', 1440, 'integer', 'verification');
        Setting::setValue('otp_max_attempts', 5, 'integer', 'verification');
        Setting::setValue('otp_lockout_minutes', 30, 'integer', 'verification');
        Setting::setValue('blind_pool_default_cooldown_days', 14, 'integer', 'privacy');

        // 2. Currencies (USD, EUR, JOD, ILS)
        $currencies = [
            ['code' => 'USD', 'symbol' => '$', 'name_ar' => 'دولار أمريكي', 'name_en' => 'US Dollar', 'rate_from_usd' => 1.000000],
            ['code' => 'EUR', 'symbol' => '€', 'name_ar' => 'يورو', 'name_en' => 'Euro', 'rate_from_usd' => 0.920000],
            ['code' => 'JOD', 'symbol' => 'د.أ', 'name_ar' => 'دينار أردني', 'name_en' => 'Jordanian Dinar', 'rate_from_usd' => 0.709000],
            ['code' => 'ILS', 'symbol' => '₪', 'name_ar' => 'شيكل', 'name_en' => 'Israeli Shekel', 'rate_from_usd' => 3.700000],
        ];
        foreach ($currencies as $cur) {
            CurrencyRate::updateOrCreate(['code' => $cur['code']], $cur + ['is_active' => true]);
        }

        // 3. Five Gaza Strip Governorates + Cities + Pickup Points
        $geo = [
            [
                'code' => 'north',
                'name_ar' => 'محافظة شمال غزة',
                'name_en' => 'North Gaza',
                'base_delivery_fee_usd' => 5.00,
                'sort_order' => 1,
                'cities' => [
                    ['name_ar' => 'جباليا', 'name_en' => 'Jabalia', 'fee' => null, 'points' => ['مركز جباليا للتسليم الكريم', 'Jabalia Dignified Pickup Hub']],
                    ['name_ar' => 'بيت لاهيا', 'name_en' => 'Beit Lahia', 'fee' => 6.00, 'points' => ['نقطة بيت لاهيا المركزية', 'Beit Lahia Central Point']],
                    ['name_ar' => 'بيت حانون', 'name_en' => 'Beit Hanoun', 'fee' => 6.50, 'points' => ['نقطة بيت حانون', 'Beit Hanoun Point']],
                ],
            ],
            [
                'code' => 'gaza',
                'name_ar' => 'محافظة غزة',
                'name_en' => 'Gaza Governorate',
                'base_delivery_fee_usd' => 4.00,
                'sort_order' => 2,
                'cities' => [
                    ['name_ar' => 'الرمال', 'name_en' => 'Al-Rimal', 'fee' => 3.50, 'points' => ['مركز الرمال للإهداء', 'Al-Rimal Gifting Center']],
                    ['name_ar' => 'الشجاعية', 'name_en' => 'Al-Shuja\'iya', 'fee' => 4.50, 'points' => ['نقطة الشجاعية', 'Al-Shuja\'iya Point']],
                    ['name_ar' => 'تل الهوى', 'name_en' => 'Tel Al-Hawa', 'fee' => 4.00, 'points' => ['نقطة تل الهوى', 'Tel Al-Hawa Point']],
                ],
            ],
            [
                'code' => 'middle',
                'name_ar' => 'المحافظة الوسطى',
                'name_en' => 'Middle Area (Deir al-Balah)',
                'base_delivery_fee_usd' => 4.00,
                'sort_order' => 3,
                'cities' => [
                    ['name_ar' => 'دير البلح', 'name_en' => 'Deir al-Balah', 'fee' => 3.50, 'points' => ['مركز دير البلح للتوزيع', 'Deir al-Balah Distribution Hub']],
                    ['name_ar' => 'النصيرات', 'name_en' => 'Nuseirat', 'fee' => 4.00, 'points' => ['نقطة النصيرات', 'Nuseirat Point']],
                    ['name_ar' => 'البريج', 'name_en' => 'Bureij', 'fee' => 4.00, 'points' => ['نقطة البريج', 'Bureij Point']],
                ],
            ],
            [
                'code' => 'khan_yunis',
                'name_ar' => 'محافظة خانيونس',
                'name_en' => 'Khan Yunis',
                'base_delivery_fee_usd' => 4.50,
                'sort_order' => 4,
                'cities' => [
                    ['name_ar' => 'خانيونس المركز', 'name_en' => 'Khan Yunis Central', 'fee' => 4.00, 'points' => ['مركز خانيونس للإهداء', 'Khan Yunis Gifting Hub']],
                    ['name_ar' => 'المواصي', 'name_en' => 'Al-Mawasi', 'fee' => 5.00, 'points' => ['نقطة المواصي', 'Al-Mawasi Point']],
                    ['name_ar' => 'بني سهيلا', 'name_en' => 'Bani Suheila', 'fee' => 4.50, 'points' => ['نقطة بني سهيلا', 'Bani Suheila Point']],
                ],
            ],
            [
                'code' => 'rafah',
                'name_ar' => 'محافظة رفح',
                'name_en' => 'Rafah',
                'base_delivery_fee_usd' => 5.00,
                'sort_order' => 5,
                'cities' => [
                    ['name_ar' => 'رفح المركز', 'name_en' => 'Rafah Central', 'fee' => 4.50, 'points' => ['مركز رفح للتسليم', 'Rafah Pickup Center']],
                    ['name_ar' => 'تل السلطان', 'name_en' => 'Tel al-Sultan', 'fee' => 5.00, 'points' => ['نقطة تل السلطان', 'Tel al-Sultan Point']],
                ],
            ],
        ];

        $governorates = [];
        foreach ($geo as $g) {
            $gov = Governorate::updateOrCreate(
                ['code' => $g['code']],
                [
                    'name_ar' => $g['name_ar'],
                    'name_en' => $g['name_en'],
                    'base_delivery_fee_usd' => $g['base_delivery_fee_usd'],
                    'sort_order' => $g['sort_order'],
                    'is_active' => true,
                ]
            );
            $governorates[$g['code']] = $gov;

            foreach ($g['cities'] as $c) {
                $city = City::updateOrCreate(
                    ['governorate_id' => $gov->id, 'name_en' => $c['name_en']],
                    [
                        'name_ar' => $c['name_ar'],
                        'delivery_fee_override_usd' => $c['fee'],
                        'is_active' => true,
                    ]
                );

                PickupPoint::updateOrCreate(
                    ['city_id' => $city->id, 'name_en' => $c['points'][1]],
                    [
                        'name_ar' => $c['points'][0],
                        'address_ar' => $c['name_ar'] . ' - ' . $g['name_ar'],
                        'address_en' => $c['name_en'] . ', ' . $g['name_en'],
                        'delivery_fee_override_usd' => 0.00,
                        'is_active' => true,
                    ]
                );
            }
        }

        // 4. Users for the 3 platform roles (Admin, Organization/Initiative, Distributor)
        User::updateOrCreate(
            ['email' => 'admin@hadeyati.com'],
            [
                'name' => 'مدير منصة هديتي',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ADMIN,
                'phone' => '+970599000001',
                'locale' => 'ar',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'org@hadeyati.com'],
            [
                'name' => 'مؤسسة / مبادر السند للتكافل',
                'organization_name' => 'مؤسسة السند للتكافل الإنساني',
                'password' => Hash::make('password'),
                'role' => User::ROLE_ORGANIZATION,
                'phone' => '+970599000002',
                'locale' => 'ar',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'distributor@hadeyati.com'],
            [
                'name' => 'أحمد الموزع الميداني',
                'password' => Hash::make('password'),
                'role' => User::ROLE_DISTRIBUTOR,
                'phone' => '+970599000003',
                'governorate_id' => $governorates['gaza']->id,
                'locale' => 'ar',
                'is_active' => true,
            ]
        );

        $demoCustomer = User::updateOrCreate(
            ['email' => 'customer@hadeyati.com'],
            [
                'name' => 'طارق المشتري',
                'password' => Hash::make('password'),
                'role' => User::ROLE_CUSTOMER,
                'phone' => '+970599000004',
                'locale' => 'ar',
                'is_active' => true,
            ]
        );

        // 5. Categories
        $categories = [
            'food-baskets' => [
                'name_ar' => 'سلال غذائية جاهزة',
                'name_en' => 'Ready Food Baskets',
                'description_ar' => 'سلال متكاملة مختارة بعناية وتغليف كريم لتلبية احتياجات الأسرة',
                'description_en' => 'Thoughtfully curated complete baskets in dignified gift packaging',
                'icon' => 'basket',
                'sort_order' => 1,
            ],
            'essential-items' => [
                'name_ar' => 'أصناف أساسية منفردة',
                'name_en' => 'Essential Single Items',
                'description_ar' => 'إهداء أصناف أساسية مباشرة كالطحين والزيت وحليب الأطفال والغاز',
                'description_en' => 'Gift essential single items such as flour, olive oil, baby formula, and essentials',
                'icon' => 'package',
                'sort_order' => 2,
            ],
            'baby-care' => [
                'name_ar' => 'رعاية الأطفال والرضع',
                'name_en' => 'Baby & Child Care',
                'description_ar' => 'طرود مخصصة للرضع والأطفال بحليب وحفاضات ومستلزمات يومية',
                'description_en' => 'Dedicated care packages for infants and children',
                'icon' => 'heart',
                'sort_order' => 3,
            ],
            'custom-baskets' => [
                'name_ar' => 'صمّم سلتك الخاصة',
                'name_en' => 'Custom Gifting Baskets',
                'description_ar' => 'اختر مكونات السلة بنفسك وأرفق بطاقة إهداء دافئة',
                'description_en' => 'Build your own basket and attach a warm personal gift card',
                'icon' => 'sparkles',
                'sort_order' => 4,
            ],
        ];

        $catModels = [];
        foreach ($categories as $slug => $data) {
            $catModels[$slug] = Category::updateOrCreate(['slug' => $slug], $data + ['is_active' => true]);
        }

        // 6. Items & Baskets
        $itemsData = [
            [
                'slug' => 'al-karama-family-basket',
                'image_path' => 'images/basket-karama.jpg',
                'category' => 'food-baskets',
                'type' => 'basket',
                'name_ar' => 'سلة الكرامة العائلية المتكاملة',
                'name_en' => 'Al-Karama Complete Family Basket',
                'short_desc_ar' => 'تكفي أسرة من 6 أفراد لمدة أسبوعين بأجود المواد التموينية الأساسية.',
                'short_desc_en' => 'Nourishes a family of 6 for two weeks with premium pantry staples.',
                'description_ar' => 'سلة غذائية متكاملة مُعدّة بعناية وتغليف إهداء كريم، تضم الأرز وزيت الزيتون والطحين والبقوليات والسكر والشاي والمعلبات الأساسية.',
                'description_en' => 'A thoughtfully assembled food basket in dignified gift packaging, containing rice, olive oil, flour, legumes, sugar, tea, and pantry staples.',
                'price_usd' => 65.00,
                'orders_count' => 142,
                'show_orders_count' => true,
                'is_featured' => true,
                'sort_order' => 1,
                'contents' => [
                    ['أرز بسمتي فاخر', 'Premium Basmati Rice', '5 كجم', '5 kg'],
                    ['طحين أبيض', 'White Flour', '10 كجم', '10 kg'],
                    ['زيت زيتون بكر / نباتي', 'Cooking & Olive Oil', '3 لتر', '3 L'],
                    ['عدس وحمص وفول', 'Lentils, Chickpeas & Fava Beans', '4 كجم', '4 kg'],
                    ['سكر وشاي وصلصة طماطم', 'Sugar, Tea & Tomato Paste', 'عبوة متكاملة', 'Assorted Pack'],
                ],
                'stocks' => ['north' => 18, 'gaza' => 45, 'middle' => 60, 'khan_yunis' => 40, 'rafah' => 8],
            ],
            [
                'slug' => 'al-baraka-essential-basket',
                'image_path' => 'images/basket-baraka.jpg',
                'category' => 'food-baskets',
                'type' => 'basket',
                'name_ar' => 'سلة البركة للأصناف اليومية',
                'name_en' => 'Al-Baraka Daily Essentials Basket',
                'short_desc_ar' => 'سلة خفيفة ومتوازنة للأسرة الصغيرة بتغليف هدية أنيق.',
                'short_desc_en' => 'Balanced daily staples basket for small families in clean gift wrap.',
                'description_ar' => 'تضم الاحتياجات اليومية الأساسية من الحبوب والزيت والمعلبات والمشروبات الساخنة.',
                'description_en' => 'Includes essential daily grains, cooking oil, canned goods, and warm beverages.',
                'price_usd' => 42.00,
                'orders_count' => 98,
                'show_orders_count' => true,
                'is_featured' => true,
                'sort_order' => 2,
                'contents' => [
                    ['أرز حبة طويلة', 'Long-grain Rice', '3 كجم', '3 kg'],
                    ['زيت طهي نباتي', 'Vegetable Oil', '2 لتر', '2 L'],
                    ['معلبات تونة ولحوم حلال', 'Halal Canned Goods', '6 علب', '6 Cans'],
                    ['بقوليات متنوعة', 'Assorted Legumes', '2 كجم', '2 kg'],
                ],
                'stocks' => ['north' => 6, 'gaza' => 35, 'middle' => 50, 'khan_yunis' => 30, 'rafah' => 12],
            ],
            [
                'slug' => 'fresh-produce-gift-box',
                'image_path' => 'images/basket-produce.jpg',
                'category' => 'food-baskets',
                'type' => 'basket',
                'name_ar' => 'صندوق الخيرات الطازجة والخضار',
                'name_en' => 'Fresh Produce & Harvest Gift Box',
                'short_desc_ar' => 'خضار وفواكه موسمية طازجة تُجمع صباح يوم التسليم.',
                'short_desc_en' => 'Seasonal fresh vegetables and fruits packed on delivery morning.',
                'description_ar' => 'تشكيلة موسمية طازجة من المزارع المحلية لتصل إلى مائدة الأسرة بأفضل جودة.',
                'description_en' => 'Locally sourced seasonal produce delivered fresh to the family table.',
                'price_usd' => 35.00,
                'orders_count' => 64,
                'show_orders_count' => true,
                'is_featured' => true,
                'sort_order' => 3,
                'contents' => [
                    ['طماطم وخيار وبطاطا', 'Tomatoes, Cucumbers & Potatoes', '6 كجم', '6 kg'],
                    ['بصل وثوم وليمون', 'Onions, Garlic & Lemons', '3 كجم', '3 kg'],
                    ['فواكه موسمية مختارة', 'Seasonal Fruits', '3 كجم', '3 kg'],
                ],
                'stocks' => ['north' => 0, 'gaza' => 15, 'middle' => 25, 'khan_yunis' => 20, 'rafah' => 5],
            ],
            [
                'slug' => 'infant-warmth-care-pack',
                'image_path' => 'images/basket-baby.jpg',
                'category' => 'baby-care',
                'type' => 'basket',
                'name_ar' => 'طرد دفء الرضع والأطفال',
                'name_en' => 'Infant & Child Warmth Care Pack',
                'short_desc_ar' => 'حليب أطفال، حفاضات، وبسكويت مغذي بتغليف لطيف مخصص للطفل.',
                'short_desc_en' => 'Baby formula, diapers, and nutritious snacks in gentle child-friendly wrap.',
                'description_ar' => 'هدية دافئة للأسرة التي تضم رضيعاً، تشمل عبوات حليب أطفال ومستلزمات عناية يومية.',
                'description_en' => 'A warm gift for families with infants, including formula and daily baby care items.',
                'price_usd' => 48.00,
                'orders_count' => 77,
                'show_orders_count' => true,
                'is_featured' => true,
                'sort_order' => 4,
                'contents' => [
                    ['حليب أطفال (مرحلة حسب العمر)', 'Infant Formula', '2 علبة', '2 Tins'],
                    ['حفاضات أطفال عالية الجودة', 'Quality Baby Diapers', '2 عبوة', '2 Packs'],
                    ['سيريلاك وبسكويت أطفال', 'Baby Cereal & Biscuits', '2 عبوة', '2 Packs'],
                ],
                'stocks' => ['north' => 10, 'gaza' => 22, 'middle' => 30, 'khan_yunis' => 18, 'rafah' => 7],
            ],
            [
                'slug' => 'flour-sack-25kg',
                'image_path' => 'images/item-flour.jpg',
                'category' => 'essential-items',
                'type' => 'single_item',
                'name_ar' => 'كيس طحين أبيض (25 كجم)',
                'name_en' => 'White Flour Sack (25 kg)',
                'unit_size_ar' => '25 كجم',
                'unit_size_en' => '25 kg',
                'short_desc_ar' => 'صنف أساسي منفرد عالي الجودة — متاح للأفراد وطلبات المؤسسات.',
                'short_desc_en' => 'High-grade essential single item — available for individuals and organizations.',
                'description_ar' => 'كيس طحين أبيض فاخر وزن 25 كجم مناسب للخبز المنزلي اليومي.',
                'description_en' => '25 kg premium white flour sack ideal for daily household baking.',
                'price_usd' => 28.00,
                'orders_count' => 215,
                'show_orders_count' => true,
                'is_featured' => true,
                'sort_order' => 5,
                'contents' => [],
                'stocks' => ['north' => 25, 'gaza' => 80, 'middle' => 100, 'khan_yunis' => 75, 'rafah' => 30],
            ],
            [
                'slug' => 'cooking-oil-box-5l',
                'image_path' => 'images/item-oil.jpg',
                'category' => 'essential-items',
                'type' => 'single_item',
                'name_ar' => 'عبوة زيت طهي نباتي (5 لتر)',
                'name_en' => 'Cooking Oil Jerrycan (5 L)',
                'unit_size_ar' => '5 لتر',
                'unit_size_en' => '5 L',
                'short_desc_ar' => 'عبوة زيت طهي نقي 5 لتر كإهداء مباشر أو ضمن طلبات الكميات.',
                'short_desc_en' => 'Pure 5-liter cooking oil container for direct gifting or bulk campaigns.',
                'description_ar' => 'زيت طهي نباتي نقي عبوة 5 لتر مغلفة بشكل محكم وآمن.',
                'description_en' => 'Sealed 5L pure vegetable cooking oil container.',
                'price_usd' => 18.00,
                'orders_count' => 53,
                'show_orders_count' => true,
                'is_featured' => false,
                'sort_order' => 6,
                'contents' => [],
                'stocks' => ['north' => 8, 'gaza' => 40, 'middle' => 55, 'khan_yunis' => 35, 'rafah' => 15],
            ],
            [
                'slug' => 'basmati-rice-1kg',
                'image_path' => 'images/item-flour.jpg',
                'category' => 'essential-items',
                'type' => 'single_item',
                'name_ar' => 'كيس أرز بسمتي فاخر',
                'name_en' => 'Premium Basmati Rice Bag',
                'unit_size_ar' => '1 كجم',
                'unit_size_en' => '1 kg',
                'short_desc_ar' => 'أرز بسمتي حبة طويلة عالي الجودة بوزن 1 كجم.',
                'short_desc_en' => 'Long-grain premium basmati rice, 1 kg pack.',
                'description_ar' => 'كيس أرز بسمتي فاخر وزن 1 كجم متوفر للإهداء المباشر أو الإضافة داخل السلال.',
                'description_en' => '1 kg bag of premium long-grain basmati rice.',
                'price_usd' => 3.50,
                'orders_count' => 28,
                'show_orders_count' => true,
                'is_featured' => false,
                'sort_order' => 8,
                'contents' => [],
                'stocks' => ['north' => 100, 'gaza' => 100, 'middle' => 100, 'khan_yunis' => 100, 'rafah' => 100],
            ],
            [
                'slug' => 'fava-beans-can-400g',
                'image_path' => 'images/basket-baraka.jpg',
                'category' => 'essential-items',
                'type' => 'single_item',
                'name_ar' => 'علبة فول مدمس',
                'name_en' => 'Canned Fava Beans',
                'unit_size_ar' => '400 جم',
                'unit_size_en' => '400 g',
                'short_desc_ar' => 'علبة فول مدمس جاهز عالية الجودة بوزن 400 جم.',
                'short_desc_en' => 'Ready-to-serve canned fava beans, 400 g.',
                'description_ar' => 'علبة فول مدمس بوزن 400 جم مناسبة للإفطار والعشاء.',
                'description_en' => '400 g canned fava beans.',
                'price_usd' => 1.60,
                'orders_count' => 19,
                'show_orders_count' => true,
                'is_featured' => false,
                'sort_order' => 9,
                'contents' => [],
                'stocks' => ['north' => 100, 'gaza' => 100, 'middle' => 100, 'khan_yunis' => 100, 'rafah' => 100],
            ],
            [
                'slug' => 'custom-sanad-basket',
                'image_path' => 'images/basket-custom.jpg',
                'category' => 'custom-baskets',
                'type' => 'custom_basket',
                'name_ar' => 'سلة هديتي المخصصة (اختيارك الشخصي)',
                'name_en' => 'Custom Hadeyati Basket (Build Your Own)',
                'short_desc_ar' => 'ابدأ بالسلة الأساسية وأضف تفضيلاتك ورسالتك الخاصة.',
                'short_desc_en' => 'Start with the base basket and tailor it with your preferences and message.',
                'description_ar' => 'خيار مرن يتيح لك تخصيص السلة الغذائية مع تغليف هدية وبطاقة إهداء مخصصة.',
                'description_en' => 'Flexible option allowing you to customize contents with a personalized gift card.',
                'price_usd' => 55.00,
                'orders_count' => 19,
                'show_orders_count' => false, // Example: new item with hidden counter
                'is_featured' => false,
                'sort_order' => 7,
                'contents' => [
                    ['مواد تموينية أساسية مختارة', 'Curated Core Staples', 'حزمة أساسية', 'Base Pack'],
                    ['بطاقة إهداء مخصصة', 'Personalized Gift Card', 'مشمولة', 'Included'],
                ],
                'stocks' => ['north' => 12, 'gaza' => 25, 'middle' => 30, 'khan_yunis' => 20, 'rafah' => 10],
            ],
        ];

        foreach ($itemsData as $it) {
            $item = Item::updateOrCreate(
                ['slug' => $it['slug']],
                [
                    'category_id' => $catModels[$it['category']]->id,
                    'type' => $it['type'],
                    'name_ar' => $it['name_ar'],
                    'name_en' => $it['name_en'],
                    'unit_size_ar' => $it['unit_size_ar'] ?? null,
                    'unit_size_en' => $it['unit_size_en'] ?? null,
                    'short_desc_ar' => $it['short_desc_ar'],
                    'short_desc_en' => $it['short_desc_en'],
                    'description_ar' => $it['description_ar'],
                    'description_en' => $it['description_en'],
                    'price_usd' => $it['price_usd'],
                    'image_path' => $it['image_path'] ?? 'images/fallback-basket.svg',
                    'image_alt_ar' => $it['name_ar'] . ' - منصة هديتي',
                    'image_alt_en' => $it['name_en'] . ' - Hadeyati Platform',
                    'orders_count' => $it['orders_count'],
                    'show_orders_count' => $it['show_orders_count'],
                    'is_featured' => $it['is_featured'],
                    'is_active' => true,
                    'sort_order' => $it['sort_order'],
                ]
            );

            $item->basketItems()->delete();
            foreach ($it['contents'] as $idx => $c) {
                BasketItem::create([
                    'basket_id' => $item->id,
                    'label_ar' => $c[0],
                    'label_en' => $c[1],
                    'quantity_label_ar' => $c[2],
                    'quantity_label_en' => $c[3],
                    'sort_order' => $idx + 1,
                ]);
            }

            foreach ($it['stocks'] as $govCode => $qty) {
                $status = $qty <= 0 ? 'out_of_stock' : ($qty <= 10 ? 'limited' : 'available');
                ItemGovernorateStock::updateOrCreate(
                    ['item_id' => $item->id, 'governorate_id' => $governorates[$govCode]->id],
                    [
                        'stock_quantity' => $qty,
                        'low_stock_threshold' => 10,
                        'availability_status' => $status,
                    ]
                );
            }
        }

        // 7. Packaging Types
        $packaging = [
            [
                'code' => 'dignified_standard',
                'name_ar' => 'تغليف إهداء كريم (مجاني)',
                'name_en' => 'Dignified Gift Wrap (Free)',
                'description_ar' => 'صندوق نظيف محكم الإغلاق يحفظ الخصوصية وبطاقة «هدية من هديتي».',
                'description_en' => 'Clean sealed box preserving dignity with a Hadeyati gift card.',
                'price_usd' => 0.00,
                'is_default' => true,
                'sort_order' => 1,
            ],
            [
                'code' => 'sand_gold_card',
                'name_ar' => 'تغليف ذهبي رملي مع بطاقة مطبوعة',
                'name_en' => 'Sand Gold Wrap & Printed Gift Card',
                'description_ar' => 'شريط ذهبي رملي أنيق وبطاقة إهداء فاخرة تحمل رسالتك.',
                'description_en' => 'Warm sand gold ribbon with a printed personal message card.',
                'price_usd' => 2.50,
                'is_default' => false,
                'sort_order' => 2,
            ],
            [
                'code' => 'family_keepsake_box',
                'name_ar' => 'صندوق إهداء فاخر قابل لإعادة الاستخدام',
                'name_en' => 'Reusable Keepsake Gift Box',
                'description_ar' => 'صندوق متين أنيق تستفيد منه الأسرة لاحقاً في التخزين المنزلي.',
                'description_en' => 'Sturdy reusable box the family can keep for home organization.',
                'price_usd' => 5.00,
                'is_default' => false,
                'sort_order' => 3,
            ],
        ];
        foreach ($packaging as $pkg) {
            PackagingType::updateOrCreate(['code' => $pkg['code']], $pkg + ['is_active' => true]);
        }

        // 8. Verified Beneficiary Pool (Encrypted PII across all 5 governorates)
        $poolSamples = [
            ['BEN-NRT-0001', 'north', 'عائلة أبو محمد النجار', '+970599110001', 6, 90],
            ['BEN-NRT-0002', 'north', 'عائلة أم كريم المصري', '+970599110002', 5, 85],
            ['BEN-GZA-0001', 'gaza', 'عائلة أبو يوسف الحلو', '+970599220001', 7, 95],
            ['BEN-GZA-0002', 'gaza', 'عائلة أم سارة الشوا', '+970599220002', 4, 80],
            ['BEN-MID-0001', 'middle', 'عائلة أبو عمر اللوح', '+970599330001', 6, 88],
            ['BEN-MID-0002', 'middle', 'عائلة أم بلال بركة', '+970599330002', 5, 82],
            ['BEN-KHY-0001', 'khan_yunis', 'عائلة أبو طارق الأغا', '+970599440001', 8, 92],
            ['BEN-KHY-0002', 'khan_yunis', 'عائلة أم نور الفرا', '+970599440002', 4, 78],
            ['BEN-RFH-0001', 'rafah', 'عائلة أبو حسن زعرب', '+970599550001', 6, 91],
            ['BEN-RFH-0002', 'rafah', 'عائلة أم لينا قشطة', '+970599550002', 5, 84],
        ];

        foreach ($poolSamples as [$code, $govCode, $name, $phone, $familySize, $priority]) {
            $gov = $governorates[$govCode];
            $city = $gov->cities()->first();
            BeneficiaryPool::updateOrCreate(
                ['code' => $code],
                [
                    'governorate_id' => $gov->id,
                    'city_id' => $city?->id,
                    'full_name_encrypted' => $name,
                    'phone_encrypted' => $phone,
                    'phone_hash' => BeneficiaryPool::hashPhone($phone),
                    'address_encrypted' => $gov->name_ar . ' - ' . ($city?->name_ar ?? ''),
                    'family_size' => $familySize,
                    'priority_score' => $priority,
                    'cooldown_days' => 14,
                    'is_verified' => true,
                    'is_active' => true,
                ]
            );
        }

        // 9. SMS Templates
        $templates = [
            [
                'code' => 'blind_otp_delivery',
                'name_ar' => 'رسالة رمز التسليم السري (Blind OTP)',
                'name_en' => 'Blind OTP Delivery Verification SMS',
                'body_ar' => 'هديتي: وصلتكم هدية كريمة (طلب :order_number). رمز استلامكم السري هو :otp — يُرجى إعطاؤه للموزع عند التسليم فقط.',
                'body_en' => 'Hadeyati: A dignified gift is on its way (Order :order_number). Your private delivery code is :otp — share it with the distributor upon receipt.',
            ],
            [
                'code' => 'order_confirmed_donor',
                'name_ar' => 'تأكيد إهداء المانح',
                'name_en' => 'Donor Gift Confirmation',
                'body_ar' => 'شكراً لعطائكم عبر هديتي. تم تأكيد طلب الإهداء رقم :order_number وجارٍ تجهيزه.',
                'body_en' => 'Thank you for gifting with Hadeyati. Your gift order :order_number is confirmed and being prepared.',
            ],
        ];
        foreach ($templates as $tpl) {
            SmsTemplate::updateOrCreate(['code' => $tpl['code']], $tpl + ['is_active' => true]);
        }

        // 10. Sample Organization Previous Benefits & Candidates (for org@hadeyati.com)
        $orgUser = User::query()->where('email', 'org@hadeyati.com')->first();
        $basketItem = Item::query()->where('slug', 'al-karama-family-basket')->first();
        $flourItem = Item::query()->where('slug', 'flour-sack-25kg')->first();
        $babyItem = Item::query()->where('slug', 'infant-warmth-care-pack')->first();

        if ($orgUser && $basketItem && $flourItem) {
            $sampleBatch = OrganizationBatch::updateOrCreate(
                ['batch_code' => 'BATCH-DEMO-001'],
                [
                    'organization_id' => $orgUser->id,
                    'title' => 'حملة السلال الغذائية — الدفعة الأولى',
                    'governorate_id' => $governorates['gaza']->id,
                    'total_recipients' => 2,
                    'delivered_count' => 2,
                    'exception_count' => 0,
                    'currency' => 'ILS',
                    'fx_rate_snapshot' => 3.700000,
                    'total_amount_usd' => 101.00,
                    'total_amount_charged' => 373.70,
                    'payment_status' => 'paid',
                    'status' => 'completed',
                    'paid_at' => now()->subDays(10),
                ]
            );

            $demoOrders = [
                ['WS-DEMO-1001', 'gaza', 'عائلة أبو رامي السقا', '+970599601001', $basketItem, 65.00, 10],
                ['WS-DEMO-1002', 'middle', 'عائلة أم يزن العطار', '+970599601002', $flourItem, 28.00, 6],
            ];

            foreach ($demoOrders as [$ordNo, $govCode, $recName, $recPhone, $itm, $priceUsd, $daysAgo]) {
                $ord = Order::updateOrCreate(
                    ['order_number' => $ordNo],
                    [
                        'donor_id' => $orgUser->id,
                        'organization_batch_id' => $sampleBatch->id,
                        'order_type' => 'organization_child',
                        'fulfillment_mode' => 'specific_recipient',
                        'governorate_id' => $governorates[$govCode]->id,
                        'recipient_name_encrypted' => $recName,
                        'recipient_phone_encrypted' => $recPhone,
                        'donor_name' => $orgUser->organization_name,
                        'currency' => 'ILS',
                        'fx_rate_snapshot' => 3.700000,
                        'subtotal_usd' => $priceUsd,
                        'delivery_fee_usd' => 4.00,
                        'total_usd' => $priceUsd + 4.00,
                        'total_charged' => round(($priceUsd + 4.00) * 3.7, 2),
                        'payment_status' => 'paid',
                        'paid_at' => now()->subDays($daysAgo),
                        'orders_counted_at' => now()->subDays($daysAgo),
                        'delivery_status' => 'delivered_otp',
                        'delivered_at' => now()->subDays($daysAgo - 1),
                    ]
                );

                OrderItem::updateOrCreate(
                    ['order_id' => $ord->id, 'item_id' => $itm->id],
                    [
                        'item_name_ar_snapshot' => $itm->name_ar,
                        'item_name_en_snapshot' => $itm->name_en,
                        'unit_price_usd_snapshot' => $priceUsd,
                        'quantity' => 1,
                        'line_total_usd_snapshot' => $priceUsd,
                    ]
                );
            }

            // Sample Candidates nominated for new benefits
            $candidates = [
                ['عائلة أبو أنس البطش', '+970599701001', 'north', 7, $basketItem->id, 'أسرة نازحة تضم 5 أطفال ولم تستفد خلال الشهر الحالي', 'nominated'],
                ['عائلة أم تالا أبو عاصي', '+970599701002', 'khan_yunis', 5, $babyItem?->id ?? $basketItem->id, 'يوجد رضيع بعمر 6 أشهر بحاجة لطرد رعاية وحليب', 'approved'],
                ['عائلة أبو سامي قشطة', '+970599701003', 'rafah', 6, $flourItem->id, 'مرشح جديد من اللجنة الميدانية في رفح', 'nominated'],
            ];

            foreach ($candidates as [$cName, $cPhone, $gCode, $fSize, $propItemId, $note, $st]) {
                OrganizationCandidate::updateOrCreate(
                    ['organization_id' => $orgUser->id, 'phone_hash' => BeneficiaryPool::hashPhone($cPhone)],
                    [
                        'governorate_id' => $governorates[$gCode]->id,
                        'city_id' => $governorates[$gCode]->cities()->value('id'),
                        'full_name_encrypted' => $cName,
                        'phone_encrypted' => $cPhone,
                        'family_size' => $fSize,
                        'proposed_item_id' => $propItemId,
                        'vulnerability_note' => $note,
                        'status' => $st,
                    ]
                );
            }
        }

        // 11. Sample Customer Purchase History (for customer@hadeyati.com)
        if ($demoCustomer && $basketItem && $flourItem) {
            $custOrd1 = Order::updateOrCreate(
                ['order_number' => 'WS-CUST-2001'],
                [
                    'donor_id' => $demoCustomer->id,
                    'order_type' => 'individual',
                    'fulfillment_mode' => 'specific_recipient',
                    'governorate_id' => $governorates['gaza']->id,
                    'recipient_name_encrypted' => 'عائلة أبو فادي الشوا',
                    'recipient_phone_encrypted' => '+970599801001',
                    'recipient_address_encrypted' => 'غزة - الرمال',
                    'donor_name' => $demoCustomer->name,
                    'donor_email' => $demoCustomer->email,
                    'currency' => 'ILS',
                    'fx_rate_snapshot' => 3.700000,
                    'subtotal_usd' => 65.00,
                    'delivery_fee_usd' => 4.00,
                    'total_usd' => 69.00,
                    'total_charged' => 255.30,
                    'payment_gateway' => 'stripe',
                    'payment_reference' => 'STRIPE-DEMO2001',
                    'payment_status' => 'paid',
                    'paid_at' => now()->subDays(5),
                    'orders_counted_at' => now()->subDays(5),
                    'delivery_status' => 'delivered_otp',
                    'delivered_at' => now()->subDays(4),
                ]
            );
            OrderItem::updateOrCreate(
                ['order_id' => $custOrd1->id, 'item_id' => $basketItem->id],
                [
                    'item_name_ar_snapshot' => $basketItem->name_ar,
                    'item_name_en_snapshot' => $basketItem->name_en,
                    'unit_price_usd_snapshot' => 65.00,
                    'quantity' => 1,
                    'line_total_usd_snapshot' => 65.00,
                ]
            );

            $blindBen = BeneficiaryPool::query()->where('governorate_id', $governorates['middle']->id)->first();
            $custOrd2 = Order::updateOrCreate(
                ['order_number' => 'WS-CUST-2002'],
                [
                    'donor_id' => $demoCustomer->id,
                    'order_type' => 'individual',
                    'fulfillment_mode' => 'blind_pool',
                    'beneficiary_pool_id' => $blindBen?->id,
                    'governorate_id' => $governorates['middle']->id,
                    'donor_name' => $demoCustomer->name,
                    'donor_email' => $demoCustomer->email,
                    'hide_sender' => true,
                    'currency' => 'ILS',
                    'fx_rate_snapshot' => 3.700000,
                    'subtotal_usd' => 28.00,
                    'delivery_fee_usd' => 4.00,
                    'total_usd' => 32.00,
                    'total_charged' => 118.40,
                    'payment_gateway' => 'jawwal_pay',
                    'payment_reference' => 'JPAY-DEMO2002',
                    'payment_status' => 'paid',
                    'paid_at' => now()->subHours(6),
                    'orders_counted_at' => now()->subHours(6),
                    'delivery_status' => 'out_for_delivery',
                ]
            );
            OrderItem::updateOrCreate(
                ['order_id' => $custOrd2->id, 'item_id' => $flourItem->id],
                [
                    'item_name_ar_snapshot' => $flourItem->name_ar,
                    'item_name_en_snapshot' => $flourItem->name_en,
                    'unit_price_usd_snapshot' => 28.00,
                    'quantity' => 1,
                    'line_total_usd_snapshot' => 28.00,
                ]
            );
        }
    }
}
