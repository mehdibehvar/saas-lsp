<?php

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        DB::transaction(function () {
            $dataSets = $this->getEventConfigData();

            foreach ($dataSets as $entry) {
                $notificationId = $this->createNotification($entry['notify_notifications']);
                $this->createEventNotification($notificationId, $entry['event_notification_configs']);
                $this->createNotificationItems($notificationId, $entry['notify_notification_items']);
            }
        });
    }

    public function down(): void
    {
        $keys = ['after_user_registered', 'after_test_result'];

        foreach ($keys as $key) {
            $eventNotificationConfig = DB::table('event_notification_configs')
                ->where('key', $key)
                ->first();

            if (!$eventNotificationConfig) {
                continue;
            }

            DB::transaction(function () use ($eventNotificationConfig) {
                $this->deleteNotificationWithItems($eventNotificationConfig->notification_id);

                DB::table('event_notification_configs')->delete($eventNotificationConfig->id);
            });
        }
    }


    private function createNotification(array $notificationData): int
    {
        return DB::table('notify_notifications')->insertGetId($notificationData);
    }

    private function createEventNotification(int $notificationId, array $configData): void
    {
        $configData['notification_id'] = $notificationId;
        DB::table('event_notification_configs')->insert($configData);
    }

    private function createNotificationItems(int $notificationId, array $items): void
    {
        foreach ($items as $item) {
            $item['notification_id'] = $notificationId;
            DB::table('notify_notification_items')->insert($item);
        }
    }

    private function deleteNotificationWithItems(?int $notificationId): void
    {
        if (!$notificationId) {
            return;
        }

        DB::table('notify_notification_items')->where('notification_id', $notificationId)->delete();
        DB::table('notify_notifications')->where('id', $notificationId)->delete();
    }

    private function getEventConfigData(): array
    {
        $eventId = DB::table('core_events')
            ->where('name_en', 'enrollment registered')
            ->first()->id;

        return [
            [
                "notify_notifications" => [
                    "title" => "اطلاع رسانی ثبت نام",
                    "visibility" => 1,
                    "status" => NotificationStatus::INIT->value,
                    "max_try_count" => 3,
                    "last_try_time" => now(),
                ],
                "event_notification_configs" => [
                    "key" => "after_user_registered",
                    "creator_id" => 145564,
                    "event_id" => $eventId,
                    "payload" => json_encode([
                        "mail_theme" => "default",
                        "mail_title" => "تشکر کرد"
                    ]),
                    "condition" => json_encode([
                        "is_send_sms"  => 1,
                        "is_send_email"  => 1,
                    ]),
                    "user_id_column" => json_encode([]),
                    "is_active" => 1,
                ],
                "notify_notification_items" => [
                    [
                        "notification_template_id" => 1,
                        "channel" => NotificationChannel::SMS->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" => json_encode([]),
                    ],
                    [
                        "notification_template_id" => 1,
                        "channel" => NotificationChannel::EMAIL->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" => json_encode([]),
                    ]
                ]

            ],
            [
                "notify_notifications" => [
                    "title" => "پس از نتیجه آزمون",
                    "visibility" => 1,
                    "status" => NotificationStatus::INIT->value,
                    "max_try_count" => 3,
                    "last_try_time" => now(),
                ],
                "event_notification_configs" => [
                    "key" => "after_test_result",
                    "creator_id" => 145564,
                    "event_id" => $eventId,
                    "condition" => json_encode([
                        "is_send_sms"  => 1,
                        "is_send_email"  => 1,
                    ]),
                    "payload" => json_encode([
                        "mail_theme" => "default",
                        "mail_title" => "تشکر کرد"
                    ]),
                    "user_id_column" => json_encode([]),
                    "is_active" => 1,
                ],
                "notify_notification_items" => [
                    [
                        "notification_template_id" => 1,
                        "channel" => NotificationChannel::SMS->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" => json_encode([]),
                    ],
                    [
                        "notification_template_id" => 1,
                        "channel" => NotificationChannel::EMAIL->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" => json_encode([]),
                    ]
                ]
            ],
            [
                "notify_notifications" => [
                    "title" => "پس از تکمیل دوره",
                    "visibility" => 1,
                    "status" => NotificationStatus::INIT->value,
                    "max_try_count" => 3,
                    "last_try_time" => now(),
                ],
                "event_notification_configs" => [
                    "key" => "course_complete_notification",
                    "creator_id" => 145564,
                    "event_id" => $eventId,
                    "condition" => json_encode([
                        "is_send_sms"  => 1,
                        "is_send_email"  => 1,
                    ]),
                    "payload" => json_encode([
                        "mail_theme" => "default",
                        "mail_title" => "تشکر کرد"
                    ]),
                    "user_id_column" => json_encode([]),
                    "is_active" => 1,
                ],
                "notify_notification_items" => [
                    [
                        "notification_template_id" => 1,
                        "channel" => NotificationChannel::SMS->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" => json_encode([]),
                    ],
                    [
                        "notification_template_id" => 1,
                        "channel" => NotificationChannel::EMAIL->value,
                        "message" => "ثبت نام شما با موفقیت انجام شد",
                        "status" => NotificationStatus::INIT->value,
                        "success_count" => 0,
                        "failed_count" => 0,
                        "payload" => json_encode([]),
                    ]
                ]
            ]
        ];
    }
};
