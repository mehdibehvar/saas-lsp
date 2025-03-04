<?php

declare(strict_types=1);

use App\Modules\Marketing\BannerPosition\Enums\BannerPositionType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    private array $positions = [
        [
            'slug' => 'site-topbar',
            'banner_type' => BannerPositionType::Html,
            'name_fa' => 'نوار بالای سایت',
            'width' => '100',
            'height' => '1000',
        ],
        [
            'slug' => 'app-slider-top',
            'banner_type' => BannerPositionType::Image,
            'name_fa' => 'اسلایدر اپلیکیشن',
            'width' => '280',
            'height' => '360',
        ],
        [
            'slug' => 'blog-post-bottom',
            'banner_type' => BannerPositionType::Image,
            'name_fa' => 'بنر زیر مقاله',
            'width' => '200',
            'height' => '800',
        ],
        [
            'slug' => 'sidebar-banners',
            'banner_type' => BannerPositionType::Image,
            'name_fa' => 'سایدبار مقالات',
            'width' => '400',
            'height' => '400',
        ],
        [
            'slug' => 'home-hero-slider',
            'banner_type' => BannerPositionType::Image,
            'name_fa' => 'اسلایدر صفحه اصلی',
            'width' => '400',
            'height' => '1000',
        ],
    ];

    public function up(): void
    {
        DB::transaction(function () {
            foreach ($this->positions as $position) {
                if (! $this->doesPositionRecordExist($position['slug'])) {
                    DB::table('marketing_banner_positions')->insert([
                        'slug' => $position['slug'],
                        'banner_type' => $position['banner_type']->value,
                        'name_fa' => $position['name_fa'],
                        'width' => $position['width'],
                        'height' => $position['height'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        DB::transaction(function () {
            foreach ($this->positions as $position) {
                if ($this->doesPositionRecordExist($position['slug'])) {
                    DB::table('marketing_banner_positions')
                        ->where('slug', $position['slug'])
                        ->delete();
                }
            }
        });
    }

    private function doesPositionRecordExist(string $slug): bool
    {
        return DB::table('marketing_banner_positions')
            ->where('slug', $slug)
            ->exists();
    }
};
