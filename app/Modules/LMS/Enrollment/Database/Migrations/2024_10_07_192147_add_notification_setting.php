<?php

use App\Core\Platform\Enums\SettingType;
use App\Modules\LMS\Enrollment\Services\EventNotificationViewManager;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public const MODULE = 'lms';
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
                    'value' => json_encode($this->getDefaultValue()),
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

    private function getDefaultValue(): array
    {
        return [
            'setting' => [
                'customService' => [
                    'className' => EventNotificationViewManager::class,
                    'params' => ["after_test_result","after_user_registered","course_complete_notification"],
                ],
            ],
        ];
    }

};
