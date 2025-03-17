<?php

namespace BPM\Database\Migrations;

use App\Core\Platform\Enums\SettingType;
use App\Core\Term\Enums\TermType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class () extends Migration{
    public function up(): void
    {
        DB::table('core_terms')
            ->insert(
                [
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Difficult',
                        'name_en' => 'Difficult',
                        'name_fa' => '😠 بدقلق',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Troublesome',
                        'name_en' => 'Troublesome',
                        'name_fa' => '🤯 پردردسر',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Wealthy',
                        'name_en' => 'Wealthy',
                        'name_fa' => '💰 ثروتمند',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Thrifty',
                        'name_en' => 'Thrifty',
                        'name_fa' => '🧮 مقتصد',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Bargainer',
                        'name_en' => 'Bargainer',
                        'name_fa' => '🤝 چانه‌زن',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Distinguished',
                        'name_en' => 'Distinguished',
                        'name_fa' => '🎩 باشخصیت',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Busy',
                        'name_en' => 'Busy',
                        'name_fa' => '⏱️ پرمشغله',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Sensitive',
                        'name_en' => 'Sensitive',
                        'name_fa' => '🥺 حساس',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Demanding',
                        'name_en' => 'Demanding',
                        'name_fa' => '⚠️ پرتوقع',
                    ],
                    [
                        'type' => TermType::Tag->value,
                        'module' => 'user',
                        'slug' => 'Loyal',
                        'name_en' => 'Loyal',
                        'name_fa' => '❤️ وفادار',
                    ],
                ]
            );
    }

    public function down(): void
    {
        DB::table('core_terms')
            ->whereIn('slug', [
                'Difficult',
                'Troublesome',
                'Wealthy',
                'Thrifty',
                'Bargainer',
                'Distinguished',
                'Busy',
                'Sensitive',
                'Demanding',
                'Loyal',
            ])
            ->where('module', 'user')
            ->delete();
    }
};
