<?php

use App\Core\Notify\Services\EventNotifyConfig\View\EventNotifyConfigSettingsView;
use App\Core\Platform\Enums\SettingType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('core_settings')
            ->updateOrInsert(
                [
                    'key' => 'lms_notifications',
                ],
                [
                    'module' => 'lms',
                    'type'   => SettingType::Json,
                    'hidden' => true,
                    'tab'    => json_encode([
                        'title' => 'تنظیمات اطلاع رسانی',
                        'slug'  => 'content',
                    ]),
                    'value' => json_encode($this->getDefaultValue()),
                ]
            )
        ;
    }

    public function down(): void
    {
        DB::table('core_settings')
            ->where('key', 'lms_notifications')
            ->delete()
        ;
    }

    private function getDefaultValue(): array
    {
        return [
            'customService' => [
                'className' => EventNotifyConfigSettingsView::class,
                'params'    => [
                    'answersheet_corrected',
                    'after_user_enrolled',
                    'course_complete',
                    'issuance_certification',
                ],
            ],
        ];
    }
};
