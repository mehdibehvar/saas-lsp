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

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration {
    public function up(): void
    {
        DB::table('notify_notifications')
            ->chunkById(
                100,
                function ($notifications) {
                    foreach ($notifications as $notification) {
                        if (DB::table('notify_channels')
                            ->where('notification_id', '=', $notification->id)
                            ->exists()) {
                            continue;
                        }
                        $channelId = DB::table('notify_channels')
                            ->insertGetId([
                                'notification_id' => $notification->id,
                                'notification_template_id' => $notification->notification_template_id,
                                'channel' => $this->getChannel($notification->type),
                                'message' => $notification->message,
                                'status' => $this->getStatusForChannel($notification->status),
                                'success_count' => $notification->success_count,
                                'failed_count' => $notification->failed_count,
                                'created_at' => $notification->created_at,
                                'updated_at' => $notification->updated_at,
                                'deleted_at' => $notification->deleted_at,
                            ])
                        ;
                        DB::table('notify_notifications_users')
                            ->where('notification_id', '=', $notification->id)
                            ->update([
                                'channel_id' => $channelId
                            ]);
                    }
                }
            );
    }

    public function down(): void
    {
        DB::table('notify_notifications')
            ->chunkById(
                100,
                function ($notifications) {
                    foreach ($notifications as $notification) {
                        $channel = DB::table('notify_channels')
                            ->where('notification_id', '=', $notification->id)
                            ->first()
                        ;
                        DB::table('notify_notifications')
                            ->where('id', '=', $notification->id)
                            ->update([
                                'notification_template_id' => $channel->notification_template_id,
                                'type' => $this->getType($channel->channel),
                                'message' => $channel->message,
                                'status' => $this->getStatusForNotification($channel->status),
                                'success_count' => $channel->success_count,
                                'failed_count' => $channel->failed_count,
                            ])
                        ;
                        DB::table('notify_channels')
                            ->where('notification_id', '=', $notification->id)
                            ->delete()
                        ;
                    }
                }
            );
    }

    private function getChannel(int $type): string
    {
        return match ($type) {
            0 => 'inapp',
            1 => 'telegram',
            2 => 'sms',
            3 => 'email',
        };
    }

    private function getType(string $channel): int
    {
        return match ($channel) {
            'inapp' => 0,
            'telegram' => 1,
            'sms' => 2,
            'email' => 3,
        };
    }

    private function getStatusForChannel(int $status): string
    {
        return match ($status) {
            0 => 'init',
            1 => 'queued',
            2 => 'sent',
            3 => 'read',
            4 => 'failed',
            5 => 'trying_to_send',
        };
    }

    private function getStatusForNotification(string $status): int
    {
        return match ($status) {
            'init' => 0,
            'queued' => 1,
            'sent' => 2,
            'read' => 3,
            'failed' => 4,
            'trying_to_send' => 5,
        };
    }
};
