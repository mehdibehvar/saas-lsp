<?php

namespace App\Modules\LMS\Product\Database\Seeders;

use App\Core\Platform\Entities\Setting;
use App\Core\Term\Entities\Term;
use App\Core\User\Entities\User;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Enums\ProductAccessType;
use App\Modules\LMS\Product\Enums\ProductItemType;
use App\Modules\LMS\Product\Enums\ProductStatus;
use App\Modules\LMS\Product\Enums\ProductType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $this->generatePhpExpertData();
        $this->generateJsExpertData();
        $this->relateTermsToCreatedProducts();
    }

    private function generatePhpExpertData()
    {
        $phpExpertData = [
            'headings' => [
                [
                    'title' => 'PHP مقدماتی',
                    'description' => 'PHP مقدماتی',
                    'chapters' => [
                        [
                            'title' => 'قدم صفر برنامه نویسی',
                            'description' => 'قدم صفر برنامه نویسی',
                            'items' => [
                                [
                                    'title' => 'اهمیت هدف گزاری و انتخاب مسیر',
                                    'description' => 'اهمیت هدف گزاری و انتخاب مسیر',
                                ],
                                [
                                    'title' => 'اهداف مختلف یک برنامه نویس',
                                    'description' => 'اهداب مختلف یک برنامه نویس',
                                ],
                                [
                                    'title' => 'هدف فریلنسری یا دورکاری',
                                    'description' => 'هدف فریلنسری یا دورکاری',
                                ],
                            ],
                        ],
                        [
                            'title' => 'مفاهیم پایه و پروتکل های وب',
                            'description' => 'مفاهیم پایه و پروتکل های وب',
                            'items' => [
                                [
                                    'title' => 'معرفی مفاهیم پایه و پروتکل',
                                    'description' => 'معرفی مفاهیم پایه و پروتکل',
                                ],
                                [
                                    'title' => 'پروتکل چیست',
                                    'description' => 'پروتکل چیست',
                                ],
                                [
                                    'title' => 'مدل و معماری شبکه اینترنت',
                                    'description' => 'مدل و معماری شبکه اینترنت',
                                ],
                            ],
                        ],
                        [
                            'title' => 'نصب و راه اندازی بستر برنامه نویسی php',
                            'description' => 'نصب و راه اندازی بستر برنامه نویسی php',
                            'items' => [
                                ['title' => 'معرفی دوره', 'description' => 'معرفی دوره'],
                                ['title' => 'آشنایی با وب سرورهای محلی php', 'description' => 'آشنایی با وب سرورهای محلی php'],
                                ['title' => 'آشنایی با وب سرور محلی xampp و کانفیگ آن', 'description' => 'آشنایی با وب سرور محلی xampp و کانفیگ آن'],
                            ],
                        ],
                        [
                            'title' => 'آموزش کار با vscode',
                            'description' => 'آموزش کار با vscode',
                            'items' => [
                                ['title' => 'آشنایی با vscode و محیط آن', 'description' => 'آشنایی با vscode و محیط آن'],
                                ['title' => 'کانفیگ تنظیمات ظاهری', 'description' => 'کانفیگ تنظیمات ظاهری'],
                                ['title' => 'مدیریت و استفاده از شورت کات ها در vscode', 'description' => 'مدیریت و استفاده از شورت کات ها در vscode'],
                            ],
                        ],
                        [
                            'title' => 'آموزش php مقدماتی',
                            'description' => 'آموزش php مقدماتی',
                            'items' => [
                                ['title' => 'آشنایی با سینتکس و قواعد نوشتاری در php', 'description' => 'آشنایی با سینتکس و قواعد نوشتاری در php'],
                                ['title' => 'معرفی سرفصل های دوره', 'description' => 'معرفی سرفصل های دوره'],
                                ['title' => 'آشنایی با متغیرها و ثابت ها در php', 'description' => 'آشنایی با متغیرها و ثابت ها در phpvscode'],
                            ],
                        ],
                    ]
                ],
                [
                    'title' => 'آموزش mysql و کار با پایگاه داده',
                    'description' => 'آموزش mysql و کار با پایگاه داده',
                    'chapters' => [
                        [
                            'title' => 'مفاهیم پایگاه داده',
                            'description' => 'مفاهیم پایگاه داده',
                            'items' => [
                                ['title' => 'پایگاه داده چیست', 'description' => 'پایگاه داده چیست'],
                                ['title' => 'آشنایی با پایگاه داده های رابطه ای (RDBMS)', 'description' => 'آشنایی با پایگاه داده های رابطه ای (RDBMS)'],
                                ['title' => 'آشنایی با SQL و امکانات آن', 'description' => 'آشنایی با SQL و امکانات آن'],
                            ],
                        ],
                        [
                            'title' => 'آموزش sql مقدماتی',
                            'description' => 'آموزش sql مقدماتی',
                            'items' => [
                                ['title' => 'آشنایی با SQL و قابلیت های آن', 'description' => 'آشنایی با SQL و قابلیت های آن'],
                                ['title' => 'آشنایی با ابزارها و کلاینت های SQL', 'description' => 'آشنایی با ابزارها و کلاینت های SQL'],
                                ['title' => 'آشنایی با MySQL', 'description' => 'آشنایی با MySQL'],
                            ],
                        ],
                        [
                            'title' => 'اتصال به پایگاه داده mysql با رابطه های mysqli و PDO',
                            'description' => 'اتصال به پایگاه داده mysql با رابطه های mysqli و PDO',
                            'items' => [
                                ['title' => 'آشنایی با رابط های اتصال به پایگاه داده در PHP', 'description' => 'آشنایی با رابط های اتصال به پایگاه داده در PHP'],
                                ['title' => 'رابط mysqli : آموزش ایجاد کانکشن و جزئیات آن و تنظیم کاراکترسِت', 'description' => 'رابط mysqli : آموزش ایجاد کانکشن و جزئیات آن و تنظیم کاراکترسِت'],
                                ['title' => 'رابط mysqli : آموزش ایجاد جداول و کاربرد آن', 'description' => 'رابط mysqli : آموزش ایجاد جداول و کاربرد آن'],
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'پروژه های مقدماتی دوره',
                    'description' => 'پروژه های مقدماتی دوره',
                    'chapters' => [
                        [
                            'title' => 'آشنایی با html , css و جاوااسکریپت برای استفاده در php',
                            'description' => 'آشنایی با html , css و جاوااسکریپت برای استفاده در php',
                            'items' => [
                                ['title' => 'آشنایی با زبان ها و تکنولوژی های Client-Side', 'description' => 'آشنایی با زبان ها و تکنولوژی های Client-Side'],
                                ['title' => 'آشنایی با HTML و CSS', 'description' => 'آشنایی با HTML و CSS'],
                                ['title' => 'آشنایی با فریمورک های HTML و CSS', 'description' => 'آشنایی با فریمورک های HTML و CSS'],
                            ],
                        ],
                        [
                            'title' => 'آموزش composer',
                            'description' => 'آموزش composer',
                            'items' => [
                                ['title' => 'آشنایی با Composer و مفاهیم مدیریت پکیج، مدیریت وابستگی و Autoloading', 'description' => 'آشنایی با Composer و مفاهیم مدیریت پکیج، مدیریت وابستگی و Autoloading'],
                                ['title' => 'آشنایی با packagist و انبار عظیم کتابخانه های PHP', 'description' => 'آشنایی با packagist و انبار عظیم کتابخانه های PHP'],
                                ['title' => 'آشنایی با فایل های phar و کاربردهای آن (Php Archive)', 'description' => 'آشنایی با فایل های phar و کاربردهای آن (Php Archive)'],
                            ],
                        ],
                        [
                            'title' => 'پروژه 7Todo‎‏: پیاده سازی TaskManager با Ajax و PHP و MySQL',
                            'description' => 'پروژه 7Todo‎‏: پیاده سازی TaskManager با Ajax و PHP و MySQL',
                            'items' => [
                                ['title' => 'تعریف پروژه، امکانات آن و طراحی پایگاه داده', 'description' => 'تعریف پروژه، امکانات آن و طراحی پایگاه داده'],
                                ['title' => 'انتخاب رابط کاربری مناسب برای پروژه و معرفی یک سایت مخزن', 'description' => 'انتخاب رابط کاربری مناسب برای پروژه و معرفی یک سایت مخزن'],
                                ['title' => 'ایجاد ساختار و فولدربندی پروژه و انتقال رابط کاربری به آن', 'description' => 'ایجاد ساختار و فولدربندی پروژه و انتقال رابط کاربری به آن'],
                            ],
                        ],
                        [
                            'title' => 'پروژه 7Map: ثبت و جستجوی لایو لوکیشن ها در نقشه تحت وب (PHP, Javascript & Ajax, MySQL)',
                            'description' => 'پروژه 7Map: ثبت و جستجوی لایو لوکیشن ها در نقشه تحت وب (PHP, Javascript & Ajax, MySQL)',
                            'items' => [
                                ['title' => 'پروژه 7Map: تعریف پروژه و امکانات آن', 'description' => 'پروژه 7Map: تعریف پروژه و امکانات آن'],
                                ['title' => 'پروژه 7Map: طراحی و ایجاد پایگاه داده پروژه', 'description' => 'پروژه 7Map: طراحی و ایجاد پایگاه داده پروژه'],
                                ['title' => 'پروژه 7Map: ایجاد ساختار پروژه، راه اندازی رابط کاربر و نمایش نقشه در آن', 'description' => 'پروژه 7Map: ایجاد ساختار پروژه، راه اندازی رابط کاربر و نمایش نقشه در آن'],
                            ],
                        ],
                    ],
                ]

            ]
        ];

        $ageRange = ['all', 'kids', 'adult'];
        $supportType = ['no-support', 'forum', 'ticketing', 'ticketing-and-forum'];
        $productSuperTypeSetting = Setting::query()->where('key', 'product_product_lms_product_supertype')->first()->options ?? [];

        $phpExpert = Product::create([
            'type' => ProductType::ExpertCourse->value,
            'supertype' => 'technical',
            'age_range' => $ageRange[count($ageRange) - 1],
            'support_type' => $supportType[count($supportType) - 1],
            'slug' => 'php expert',
            'title' => 'php expert',
//            'stream_service' => $this->faker->name,
//            'stream_id' => $this->faker->randomNumber(1, 20),
            'starts_at' => '2023-04-04 10:51:28',
            'sale_starts_at' => '2023-04-04 10:51:28',
            'access_type' => Arr::random(ProductAccessType::cases())->value,
            'category_id' => 1,
            'pre_reqs' => '{}',
            'tags' => '{}',
            'estimated_time' => rand(1000, 9000),
            'price' => 3200000,
            'max_discount_percent' => 50,
            'status' => Arr::random(ProductStatus::cases())->value,
            'is_on_sale' => rand(0, 1),
            'creator_id' => User::inRandomOrder()->first()->id,
        ]);

        $this->persistToDatabase($phpExpertData, $phpExpert);
    }

    private function generateJsExpertData()
    {
        $jsExpertData = [
            'headings' => [
                [
                    'title' => 'مقدمات',
                    'description' => 'مفاهیم پایه',
                    'chapters' => [
                        [
                            'title' => 'مفاهیم پایه و پروتکل های وب',
                            'description' => 'مفاهیم پایه و پروتکل های وب',
                            'items' => [
                                [
                                    'title' => 'معرفی مفاهیم پایه و پروتکل ها',
                                    'description' => 'معرفی مفاهیم پایه و پروتکل ها',
                                ],
                                [
                                    'title' => 'پروتکل چیست؟',
                                    'description' => 'پروتکل چیست؟',
                                ],
                                [
                                    'title' => 'مدل و معماری شبکه اینترنت',
                                    'description' => 'مدل و معماری شبکه اینترنت',
                                ],
                            ],
                        ],
                        [
                            'title' => 'راه اندازی بستر برنامه نویسی جاوا اسکریپت',
                            'description' => 'راه اندازی بستر برنامه نویسی جاوا اسکریپت',
                            'items' => [
                                [
                                    'title' => 'معرفی دوره متخصص جاوااسکریپت',
                                    'description' => 'معرفی دوره متخصص جاوااسکریپت',
                                ],
                                [
                                    'title' => 'آشنایی با ویرایشگر Visual Studio Code',
                                    'description' => 'آشنایی با ویرایشگر Visual Studio Code',
                                ],
                                [
                                    'title' => 'آشنایی با مرورگر Google Chrome',
                                    'description' => 'آشنایی با مرورگر Google Chrome',
                                ],
                            ],
                        ],
                        [
                            'title' => 'جاوا اسکریپت مقدماتی جدید',
                            'description' => 'جاوا اسکریپت مقدماتی جدید',
                            'items' => [
                                ['title' => 'معرفی جاوا اسکریپت و مرور ویژگی‌های آن', 'description' => 'معرفی جاوا اسکریپت و مرور ویژگی‌های آن'],
                                ['title' => 'چرا باید جاوا اسکریپت را یاد بگیریم؟', 'description' => 'چرا باید جاوا اسکریپت را یاد بگیریم؟'],
                                ['title' => 'سکوهای جاوااسکریپت', 'description' => 'سکوهای جاوااسکریپت'],
                            ],
                        ],
                        [
                            'title' => 'آموزش گیت',
                            'description' => 'آموزش گیت',
                            'items' => [
                                ['title' => 'آشنایی با Git و چرایی استفاده از آن', 'description' => 'آشنایی با Git و چرایی استفاده از آن'],
                                ['title' => 'نصب و شروع کار با گیت', 'description' => 'نصب و شروع کار با گیت'],
                                ['title' => 'کانفیگ کردن git', 'description' => 'کانفیگ کردن git'],
                            ],
                        ],
                        [
                            'title' => 'وبینار اول دوره متخصص جاوا اسکریپت',
                            'description' => 'وبینار اول دوره متخصص جاوا اسکریپت',
                            'items' => [
                                ['title' => 'ویدیوی کامل وبینار', 'description' => 'ویدیوی کامل وبینارphp'],
                            ],
                        ],
                    ]
                ],
                [
                    'title' => 'سطح متوسط',
                    'description' => 'سطح متوسط',
                    'chapters' => [
                        [
                            'title' => 'جاوا اسکریپت سطح متوسط',
                            'description' => 'جاوا اسکریپت سطح متوسط',
                            'items' => [
                                ['title' => 'Best Practiceها در کدهای جاوا اسکریپت', 'description' => 'Best Practiceها در کدهای جاوا اسکریپت'],
                                ['title' => 'اشاره گر this و شرایط مختلف آن', 'description' => 'اشاره گر this و شرایط مختلف آن'],
                                ['title' => 'معرفی DOM و پیمایش در Element ها', 'description' => 'معرفی DOM و پیمایش در Element ها'],
                            ],
                        ],
                        [
                            'title' => 'جاوا اسکریپت سطح پیشرفته',
                            'description' => 'جاوا اسکریپت سطح پیشرفته',
                            'items' => [
                                ['title' => 'ریجکس و استفاده از قدرت آن در جاوا اسکریپت', 'description' => 'ریجکس و استفاده از قدرت آن در جاوا اسکریپت'],
                                ['title' => 'انمیشن‌ها در جاوا اسکریپت', 'description' => 'انمیشن‌ها در جاوا اسکریپت'],
                                ['title' => 'مدیریت خطاها در جاوا اسکریپت', 'description' => 'مدیریت خطاها در جاوا اسکریپت'],
                            ],
                        ],
                        [
                            'title' => 'آموزش کامل JSON',
                            'description' => 'آموزش کامل JSON',
                            'items' => [
                                ['title' => 'آموزش JSON و کاربردهای آن', 'description' => 'آموزش JSON و کاربردهای آن'],
                                ['title' => 'نکته ها و ابزارهای مفید کار با JSON', 'description' => 'نکته ها و ابزارهای مفید کار با JSON'],
                                ['title' => 'نکته مهم در مورد جلسات مثال استفاده از json در زبان های مختلف', 'description' => 'نکته مهم در مورد جلسات مثال استفاده از json در زبان های مختلف'],
                            ],
                        ],
                    ],
                ],
                [
                    'title' => 'سطح پیشرفته',
                    'description' => 'سطح پیشرفته',
                    'chapters' => [
                        [
                            'title' => 'آشنایی با ES6 و جاوااسکریپت جدید',
                            'description' => 'آشنایی با ES6 و جاوااسکریپت جدید',
                            'items' => [
                                ['title' => 'مقدمه و معرفی', 'description' => 'مقدمه و معرفی'],
                                ['title' => 'اسکوپ‌ها و Let', 'description' => 'اسکوپ‌ها و Let'],
                                ['title' => 'کلاس‌ها قسمت اول', 'description' => 'کلاس‌ها قسمت اول'],
                            ],
                        ],
                        [
                            'title' => 'حل مسئله با جاوااسکریپت',
                            'description' => 'حل مسئله با جاوااسکریپت',
                            'items' => [
                                ['title' => 'معرفی', 'description' => 'معرفی'],
                                ['title' => 'اعمال تغییرات با استفاده از style', 'description' => 'اعمال تغییرات با استفاده از style'],
                                ['title' => 'پیاده سازی accordion (روش اول)', 'description' => 'پیاده سازی accordion (روش اول)'],
                            ],
                        ],
                    ],
                ]

            ]
        ];

        $ageRange = ['all', 'kids', 'adult'];
        $supportType = ['no-support', 'forum', 'ticketing', 'ticketing-and-forum'];
        $productSuperTypeSetting = Setting::query()->where('key', 'product_product_lms_product_supertype')->first()->options ?? [];

        $jsExpert = Product::create([
            'type' => ProductType::ExpertCourse->value,
            'supertype' => 'technical',
            'age_range' => $ageRange[count($ageRange) - 1],
            'support_type' => $supportType[count($supportType) - 1],
            'slug' => 'js expert',
            'title' => 'js expert',
//            'stream_service' => $this->faker->name,
//            'stream_id' => $this->faker->randomNumber(1, 20),
            'starts_at' => '2023-04-04 10:51:28',
            'sale_starts_at' => '2023-04-04 10:51:28',
            'access_type' => Arr::random(ProductAccessType::cases())->value,
            'category_id' => 1,
            'pre_reqs' => '{}',
            'tags' => '{}',
            'estimated_time' => rand(1000, 9000),
            'price' => 3200000,
            'max_discount_percent' => 50,
            'status' => Arr::random(ProductStatus::cases())->value,
            'is_on_sale' => rand(0, 1),
            'creator_id' => User::inRandomOrder()->first()->id,
        ]);

        $this->persistToDatabase($jsExpertData, $jsExpert);
    }

    private function persistToDatabase(array $fakeData, $product)
    {
        foreach ($fakeData['headings'] as $headingOrder => $heading) {
            ProductItem::create([
                'product_id' => $product->id,
                'teacher_id' => rand(0, Faculty::all()->count()),
                'type' => ProductItemType::Heading->value,
                'title' => $heading['title'],
                'is_demo' => 0,
                'is_wrapper' => 1,
                'order' => $headingOrder + 1,
                'creator_id' => $product->creator_id,
            ]);

            foreach ($heading['chapters'] as $chapterOrder => $chapter) {
                $createdChapter = ProductItem::create([
                    'product_id' => $product->id,
                    'type' => ProductItemType::Chapter->value,
                    'title' => $chapter['title'],
                    'is_demo' => 0,
                    'is_wrapper' => 1,
                    'order' => $chapterOrder + $headingOrder + 1,
                    'creator_id' => $product->creator_id,
                ]);


                foreach ($chapter['items'] as $itemOrder => $item) {
                    ProductItem::create([
                        'product_id' => $product->id,
                        'teacher_id' => rand(0, Faculty::all()->count()),
                        'type' => ProductItemType::Video->value,
                        'title' => $item['title'],
                        'creator_id' => $product->creator_id,
                        'parent_id' => $createdChapter->id,
                        'order' => $itemOrder + $chapterOrder + $headingOrder + 1,
                    ]);
                }
            }
        }
    }

    private function relateTermsToCreatedProducts()
    {
        $products = Product::all();

        $categories = Term::factory(3)->create([
            'module' => 'lms',
            'type' => 'category'
        ]);

        $tags = Term::factory(3)->create([
            'module' => 'lms',
            'type' => 'tag'
        ]);

        $products->each(function (Product $product) use ($categories, $tags) {
            $product->terms()->attach($categories->take(1));
            $product->terms()->attach($tags->take(1));
        });
    }
}
