<?php

use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public const MODULE = 'LMS';
    public const KEY = 'lms_notifications';
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        DB::table('core_settings')
            ->updateOrInsert(
                ['key' => self::KEY],
                [
                    'module' => self::MODULE,
                    'type'   => SettingType::Json,
                    'hidden' => true,
                    'tab'    => json_encode([
                        'title' => 'تنظیمات اطلاع رسانی',
                        'slug'  => 'content',
                    ]),
                ]
            );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', self::KEY)
            ->delete();
    }
};
