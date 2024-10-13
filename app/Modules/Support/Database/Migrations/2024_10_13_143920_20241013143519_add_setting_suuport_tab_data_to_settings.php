<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private const KEY ='support_notifications';
    public function up(): void
    {
            DB::table('core_settings')->updateOrInsert(
                [
                    'key' => self::KEY,
                ],
                [
                    'module' => 'support',
                    'type'   => SettingType::Json,
                    'hidden' => true,
                    'tab'    => json_encode([
                        'title' => 'تنظیمات اطلاع رسانی',
                        'slug'  => 'content',
                    ]),
                ]
            );
    }

    public function down(): void
    {
            DB::table('core_settings')
                ->where('key', '=', self::KEY)
                ->delete()
            ;
    }


};
