<?php

namespace App\Core\BPMS\Events;

use App\Core\General\Services\BusinessEvent\TargetUserItem;
use App\Core\General\Services\BusinessEvent\TargetUsers;

trait TaskAvailableUsers
{
    public static function targetUsers(): TargetUsers
    {
        return parent::targetUsers()
            ->put(
                'bpms_tasks.owner_id',
                new TargetUserItem(
                    'پیگیری کننده تسک',
                    static function (self $event) {
                        return $event->task->owner;
                    }
                ),
            )
            ->put(
                'bpms_tasks.created_by',
                new TargetUserItem(
                    'ایجاد کننده تسک',
                    static function (self $event) {
                        return $event->task->creator;
                    }
                ),
            )
            ->put(
                'bpms_workflows.workflow_manager',
                new TargetUserItem(
                    'مدیر فرآیند',
                    static function (self $event) {
                        return $event->task->workflow->manager;
                    }
                ),
            )
            ->put(
                'bpms_workflows.distributionManagers',
                new TargetUserItem(
                    'مسئولان توزیع فرآیند',
                    static function (self $event) {
                        return $event->task->workflow->distributionManagers;
                    }
                ),
            )
            ->put(
                'bpms_workflows.ownerCandidates',
                new TargetUserItem(
                    'دریافت کنندگان مجاز تسک‌های فرآیند',
                    static function (self $event) {
                        return $event->task->workflow->ownerCandidates;
                    }
                ),
            )
        ;
    }
}
