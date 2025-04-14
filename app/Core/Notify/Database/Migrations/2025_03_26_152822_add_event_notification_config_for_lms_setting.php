<?php

use App\Core\Notify\Enums\NotificationChannel;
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
        $this->makeEvent();
        DB::transaction(function () {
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
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('core_events')
            ->where('event', 'App\\Modules\\LMS\\Product\\Events\\IssuanceCertification')
            ->delete();
        DB::table('event_notify_configs')
            ->whereIn('name', ['issuance_certification'])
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
                'اطلاع رسانی صدور مدرک',
                'issuance_certification',
                'issuance certification',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'سلام #user.display_name#
مدرک شما برای دوره #course.title# صادر شد
#cert.link#
#brand.name#',
                        'مدرک دوره #course.title# برای شما صادر شد.',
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
                'user_id_column' => 'lms_certifications.lms_enrollments.users.id',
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

    private function makeEvent(): void
    {
        DB::table('core_events')->updateOrInsert(
            [
                'event' => 'App\\Modules\\LMS\\Product\\Events\\IssuanceCertification',
            ],
            [
                'module' => 'lms',
                'interface' => 'App\\Core\\General\\Contracts\\Events\\BusinessEvent',
                'name_en' => 'issuance certification',
                'name_fa' => 'صدور مدرک',
                'payload' => json_encode([
                    'columns' => [
                        'users.id' => 'کاربر اقدام کننده',
                        'users.job_id' => '',
                        'users.persona_id' => '',
                        'lms_certifications.enrollment_id' => '',
                        'lms_certifications.duration_hours' => '',
                        'lms_certifications.deleted_at_unix' => '',
                    ],
                    'properties' => [
                        'users' => 'user',
                        'lms_certifications' => 'certification',
                    ],
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
};
