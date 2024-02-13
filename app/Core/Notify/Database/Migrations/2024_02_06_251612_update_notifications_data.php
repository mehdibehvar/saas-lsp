<?php

declare(strict_types=1);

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
                        if ($this->existsNotificationItem($notification->id)) {
                            continue;
                        }
                        $notificationItemStatus = $this->convertNotifyStatusToItemStatus($notification);
                        $itemId = $this->insertItem($notification, $notificationItemStatus);
                        $notificationId = $this->updateNotification($notification->id, $notificationItemStatus);
                        $notifierId = $this->updateNotifiers($notification->id, $itemId);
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
                        $item = $this->getNotificationItem($notification->id);
                        $notificationId = $this->updateNotificationData($notification->id, $item);
                        $deletedId = $this->deleteNotificationItem($notification->id);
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

    private function convertNotifyStatusToItemStatus(object $notification): string
    {
        if (DB::table('notify_notifications_users')
            ->where('notification_id', '=', $notification->id)
            ->where('status', '=', 2)
            ->count() === DB::table('notify_notifications_users')
                ->where('notification_id', '=', $notification->id)
                ->count()) {
            return 'sent';
        }

        $status = $notification->old_status;
        return match ($status) {
            0 => 'init',
            1, 5, 2, 3 => 'sending',
            4 => 'failed',
        };
    }

    private function convertNotificationItemStatusToNotificationStatus(string $status): int
    {
        return match ($status) {
            'init' => 0,
            'sending' => 1,
            'sent' => 2,
            'failed' => 4,
        };
    }

    private function existsNotificationItem(int $notificationId): bool
    {
        return DB::table('notify_notification_items')
            ->where('notification_id', '=', $notificationId)
            ->exists();
    }

    private function insertItem(object $notification, string $notificationItemStatus): int
    {
        return DB::table('notify_notification_items')
            ->insertGetId([
                'notification_id' => $notification->id,
                'notification_template_id' => $notification->notification_template_id,
                'channel' => $this->getChannel($notification->old_type),
                'message' => $notification->message,
                'status' => $notificationItemStatus,
                'success_count' => $notification->success_count,
                'failed_count' => $notification->failed_count,
                'created_at' => $notification->created_at,
                'updated_at' => $notification->updated_at,
                'deleted_at' => $notification->deleted_at,
            ]);
    }

    private function updateNotification(int $notificationId, string $notificationItemStatus): int
    {
        $type = 'custom';
        if (DB::table('notify_notifications_users')
                ->where('notification_id', '=', $notificationId)
                ->count() > 1) {
            $type = 'mass';
        }

        return DB::table('notify_notifications')
            ->where('id', '=', $notificationId)
            ->update([
                'status' => $notificationItemStatus,
                'type' => $type,
            ]);
    }

    private function updateNotifiers(int $notificationId, int $itemId): int
    {
        return DB::table('notify_notifications_users')
            ->where('notification_id', '=', $notificationId)
            ->update([
                'notification_item_id' => $itemId
            ]);
    }

    private function getNotificationItem(int $notificationId): null|object
    {
        return DB::table('notify_notification_items')
            ->where('notification_id', '=', $notificationId)
            ->first();
    }

    private function updateNotificationData(int $notificationId, ?object $item): int
    {
        if (null === $item) {
            return $notificationId;
        }

        return DB::table('notify_notifications')
            ->where('id', '=', $notificationId)
            ->update([
                'notification_template_id' => $item->notification_template_id,
                'old_type' => $this->getType($item->channel),
                'message' => $item->message,
                'old_status' => $this->convertNotificationItemStatusToNotificationStatus($item->status),
                'success_count' => $item->success_count,
                'failed_count' => $item->failed_count,
            ]);
    }

    private function deleteNotificationItem(int $notificationId): int
    {
        return DB::table('notify_notification_items')
            ->where('notification_id', '=', $notificationId)
            ->delete();
    }
};
