<?php

use App\Core\Platform\Enums\SettingType;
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
            'users' => [
                'sms' => 'on',
                'sms_content' => "#user.display.name# عزیز\n" .
                    "باتشکر از خرید شما دوره #cource.title# برای شما فعال شد.\n" .
                    "برای نحوه مشاهده دوره روی لینک زیر بزنید.\n" .
                    "#cource.url#",
                'email' => 'on',
                'email_title' => 'دوره #cource.title# برای شما فعال شد',
                'email_content' => "#user.display.name# عزیز\n" .
                    "باتشکر از خرید شما دوره #cource.title# برای شما فعال شد.\n" .
                    "برای نحوه مشاهده دوره روی لینک زیر بزنید.\n" .
                    "#cource.url#"
            ],
            'result_exam' => [
                'sms_content' => "#user.display_name# عزیز\n" .
                    "شما با امتیاز #answersheet.score# در آزمون #exam.title#\n" .
                    "#answersheet.status# شدید\n" .
                    "مشاهده آزمون #answersheet.url#",
                'email_title' => 'نتیجه آزمون #exam.title# مشخص شد',
                'email' => 'on',
                'email_content' => "#user.display_name# عزیز\n" .
                    "شما با امتیاز #answersheet.score# در آزمون #exam.title#\n" .
                    "#answersheet.status# شدید\n" .
                    "مشاهده آزمون #answersheet.url#"
            ],
        ];
    }

};
