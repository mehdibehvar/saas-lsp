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
            ->whereIn(
                'name',
                [
                    'after_create_proforma',
                    'after_approve_proforma',
                    'after_pay_installment',
                    'after_complete_installments',
                    'after_pay_cash_invoice',
                ]
            )
            ->delete()
        ;
    }

    private function getEventConfigData(int $creatorId): array
    {
        return [
            $this->getEventNotifyConfig(
                $creatorId,
                'بعد از صدور پیش فاکتور',
                'after_create_proforma',
                'proforma created',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'پیش فاکتور با شماره #invoice.number# برای شما صادر شد و در انتظار تایید مالی است.
پس از تایید مالی لینک پرداخت را برای شما ارسال خواهیم کرد',
                        'پیش فاکتور با شماره #invoice.number# برای شما صادر شد'
                    ),
                ]
            ),
            $this->getEventNotifyConfig(
                $creatorId,
                'بعد از تایید پیش فاکتور',
                'after_approve_proforma',
                'proforma approved',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        "پیش فاکتور شما به شماره #invoice.number# تایید مالی را دریافت کرد و از لینک زیر قابل پرداخت است
#invoice.link#
#site_title#",
                        'پیش فاکتور با شماره #invoice.number# تایید شد',
                    ),
                ]
            ),
            $this->getEventNotifyConfig(
                $creatorId,
                'بعد از پرداخت قسط',
                'after_pay_installment',
                'invoice installment paid',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'پرداخت شما با موفقیت برای فاکتور شماره #invoice.number# انجام شد',
                        'پرداخت قسط',
                    ),
                ]
            ),
            $this->getEventNotifyConfig(
                $creatorId,
                'بعد از تکمیل اقساط',
                'after_complete_installments',
                'invoice installments totally paid',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'با تشکر از پرداخت شما، فاکتور شماره #invoice.number# به صورت کامل تسویه شد',
                        'فاکتور شما تسویه شد',
                    ),
                ]
            ),
            $this->getEventNotifyConfig(
                $creatorId,
                'بعد از پرداخت پیش فاکتور نقدی',
                'after_pay_cash_invoice',
                'cash invoice paid',
                [
                    $this->getEventNotifyConfigChannel(
                        NotificationChannel::SMS->value,
                        'پرداخت شما با موفقیت برای فاکتور شماره #invoice.number# انجام شد
#invoice.link#
#site_title#',
                        'پرداخت فاکتور نقدی',
                    ),
                ]
            ),
        ];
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
