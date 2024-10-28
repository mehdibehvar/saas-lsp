<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

use App\Core\Notify\Enums\NotificationChannel;
use App\Core\Notify\Enums\NotificationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public function up(): void
    {
        Artisan::call('fetch:events');
        DB::transaction(function (): void {
            $this->processEventConfigData();
        });
    }

    private function processEventConfigData(): void
    {
        $dataSets = $this->getEventConfigData();

        foreach ($dataSets as $entry) {
            $notificationId = $this->createNotification($entry['notify_notifications']);
            $this->createEventNotification($notificationId, $entry['event_notification_configs']);
            $this->createNotificationItems($notificationId, $entry['notify_notification_items']);
        }
    }

    public function down(): void
    {
        $keys = ['after_user_registered', 'after_test_result'];

        foreach ($keys as $key) {
            $eventNotificationConfig = DB::table('event_notification_configs')
                ->where('key', $key)
                ->first()
            ;

            if (!$eventNotificationConfig) {
                continue;
            }

            DB::transaction(function () use ($eventNotificationConfig): void {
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
        return [
            $this->getNotificationConfig(
                'اطلاع رسانی ثبت نام',
                'after_user_registered',
                'enrollment registered',
                'دوره #course.title# برای شما فعال شد.',
                [
                    $this->getNotificationItem(
                        NotificationChannel::SMS->value,
                        'عزیز #user.display_name#
باتشکر از خرید شما، دوره #course.title# برای شما فعال شد.
لطفاً برای نحوه مشاهده دوره روی لینک زیر بزنید.
#course.url#'
                    ),
                    $this->getNotificationItem(
                        NotificationChannel::EMAIL->value,
                        'دوره #course.title# برای شما فعال شد.
عزیز #user.display_name#
باتشکر از خرید شما، دوره #course.title# برای شما فعال شد.
لطفاً برای نحوه مشاهده دوره روی لینک زیر بزنید.'
                    ),
                ]
            ),
            $this->getNotificationConfig(
                'پس از نتیجه آزمون',
                'after_test_result',
                'exam result event',
                'عزیز #user.display_name#',
                [
                    $this->getNotificationItem(
                        NotificationChannel::SMS->value,
                        'عزیز #user.display_name#
شما با امتیاز #answersheet.score# در آزمون #exam.title#
#answersheet.status# شدید
مشاهده آزمون: #answersheet.url#'
                    ),
                    $this->getNotificationItem(
                        NotificationChannel::EMAIL->value,
                        'عزیز #user.display_name#
شما با امتیاز #answersheet.score# در آزمون #exam.title#
#answersheet.status# شدید
مشاهده آزمون: #answersheet.url#'
                    ),
                ]
            ),
            $this->getNotificationConfig(
                'پس از تکمیل دوره',
                'course_complete_notification',
                'course completed event',
                'تشکر کرد',
                [
                    $this->getNotificationItem(
                        NotificationChannel::SMS->value,
                        'ثبت نام شما با موفقیت انجام شد'
                    ),
                    $this->getNotificationItem(
                        NotificationChannel::EMAIL->value,
                        'ثبت نام شما با موفقیت انجام شد'
                    ),
                ]
            ),
        ];
    }

    private function getNotificationConfig(string $title, string $key, string $eventName, string $mailTitle, array $notificationItems): array
    {
        return [
            'notify_notifications' => [
                'title'         => $title,
                'visibility'    => 1,
                'status'        => NotificationStatus::INIT->value,
                'max_try_count' => 3,
                'last_try_time' => now(),
            ],
            'event_notification_configs' => [
                'key'        => $key,
                'creator_id' => 145564,
                'event_id'   => DB::table('core_events')->where('name_en', $eventName)->first()->id,
                'payload'    => json_encode([
                    'mail_theme' => 'default',
                    'mail_title' => $mailTitle,
                ]),
                'condition' => json_encode([
                    'is_send_sms'   => 1,
                    'is_send_email' => 1,
                ]),
                'user_id_column' => json_encode([]),
                'is_active'      => 1,
            ],
            'notify_notification_items' => $notificationItems,
        ];
    }

    private function getNotificationItem(string $channel, string $message): array
    {
        return [
            'notification_template_id' => 1,
            'channel'                  => $channel,
            'message'                  => $message,
            'status'                   => NotificationStatus::INIT->value,
            'success_count'            => 0,
            'failed_count'             => 0,
            'payload'                  => json_encode([]),
        ];
    }
};
