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
        $creatorId = DB::table('users')
            ->join('hr_employees', 'users.id', '=', 'hr_employees.user_id')
            ->join('hr_positions', 'hr_employees.position_id', '=', 'hr_positions.id')
            ->where('hr_positions.name_en', 'platform_owner')
            ->select('users.id')
            ->first()
            ?->id
        ;
        $dataSets = $this->getEventConfigData($creatorId);

        foreach ($dataSets as $entry) {
            $notifyId = $this->createEventNotifyConfig($entry['event_notify_configs']);
            $this->createNotifyConfigChannels($notifyId, $entry['event_notify_config_channels']);
        }
    }

    public function down(): void
    {
        DB::table('event_notify_configs')
            ->whereIn('name', ['after_user_enrolled', 'answersheet_corrected', 'course_complete_notification'])
            ->delete()
        ;
    }

    private function createEventNotifyConfig(array $configData): int
    {
        return DB::table('event_notify_configs')->insertGetId($configData);
    }

    private function createNotifyConfigChannels(int $notifyId, array $notifyChannels): void
    {
        foreach ($notifyChannels as $notifyChannel) {
            $notifyChannel['event_notify_config_id'] = $notifyId;
            DB::table('event_notify_config_channels')->insert($notifyChannel);
        }
    }

    private function getEventConfigData(int $creatorId): array
    {
        return [
            $this->getEventNotifyConfig(
                $creatorId,
                'اطلاع رسانی ثبت نام',
                'after_user_enrolled',
                'enrollment registered',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'عزیز #actor.display_name#
باتشکر از خرید شما، دوره #course.title# برای شما فعال شد.',
                        'دوره #course.title# برای شما فعال شد.'
                    ),
                ]
            ),
            $this->getEventNotifyConfig(
                $creatorId,
                'پس از نتیجه آزمون',
                'answersheet_corrected',
                'answersheet corrected',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'عزیز #actor.display_name#
شما با امتیاز #answersheet.score# در آزمون دوره #course.title#
#answersheet.status# شدید',
                        'عزیز #actor.display_name#',
                    ),
                ]
            ),
            $this->getEventNotifyConfig(
                $creatorId,
                'پس از تکمیل دوره',
                'course_complete_notification',
                'course completed',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'عزیز #actor.display_name#
شما با موفقیت دوره #course.title# را به پایان رساندید',
                        'تشکر کرد',
                    ),
                ]
            ),
        ];
    }

    private function getEventNotifyConfig(
        int    $creatorId,
        string $title,
        string $name,
        string $eventName,
        array  $eventNotifyConfigChannels,
    ): array {
        $event = DB::table('core_events')
            ->where('name_en', $eventName)
            ->first();

        return [
            'event_notify_configs' => [
                'name'        => $name,
                'title'       => $title,
                'creator_id' => $creatorId,
                'event_id'   => $event->id,
                'user_id_column' => 'users.id',
                'condition' => json_encode([]),
                'is_active'      => 1,
            ],
            'event_notify_config_channels' => $eventNotifyConfigChannels,
        ];
    }

    private function getEventNotifyConfigChannel(
        string $channel,
        string $message,
        string $subject
    ): array {
        return [
            'notification_template_id' => null,
            'channel'                  => $channel,
            'message'                  => $message,
            'email_theme'              => 'default',
            'email_subject'            => $subject,
        ];
    }
};
