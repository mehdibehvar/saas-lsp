<?php

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationStatus;
use App\Core\Platform\Event\Entities\Event;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $data = $this->getEventConfigData();
        DB::transaction(function() use ($data) {
            foreach ($data as $item) {
                $notificationId = DB::table('notify_notifications')
                    ->insertGetId($item['notify_notifications']);
//                dd(array_merge($item['event_notification_configs'], ['notification_id' => $notificationId]));
                DB::table('event_notification_configs')
                    ->insert(array_merge($item['event_notification_configs'], ['notification_id' => $notificationId]));
            }
        });
    }

    public function down(): void
    {
        $data = $this->getEventConfigData();

        foreach ($data as $item) {
            try {
                foreach ($item as $tableName => $conditions) {
                    DB::table($tableName)
                        ->where($conditions)
                        ->delete();
                }
            } catch (\Exception $e) {
                Log::error("Error deleting from {$tableName}: " . $e->getMessage());
            }
        }
    }

    private function getEventConfigData(): array
    {
        return [
            [
                "event_notification_configs" => [
                    "creator_id" => 145564,
                    "event_id" => Event::where('name_en','enrollment registered')->first()->id,
                    "payload" =>json_encode([
                        "mail_theme" => "default",
                        "mail_title" => null,
                    ]),
                    "user_id_column" => json_encode([]),
                    "is_active" => 1,
                ],
                "notify_notifications" => [
                    "title" => "اطلاع رسانی ثبت نام",
                    "visibility" => 1,
                    "status" => "init",
                    "max_try_count" => 3,
                    "last_try_time" => now(),
                ],
                "notify_notification_items" => [
                    [
                        "notification_template_id" =>1,
                        "channel" => NotificationChannel::SMS->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" =>json_encode([]),
                    ],
                    [
                        "notification_template_id" =>1,
                        "channel" => NotificationChannel::EMAIL->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" =>json_encode([]),
                    ]
                ]
            ]
        ];
    }
};
