<?php

namespace App\Core\BPMS\Events;

use App\Core\General\Contracts\Events\TargetUsers as AvailableUsersContract;
use App\Core\General\Services\BusinessEvent\TargetUserItem;

trait TaskAvailableUsers
{
    public static function targetUsers(): AvailableUsersContract
    {
        return parent::targetUsers()
            ->addTargetUserItem(
                'bpms_tasks.owner_id',
                new TargetUserItem(
                    'پیگیری کننده تسک',
                    static function (self $event) {
                        return $event->task->owner;
                    }
                ),
            )
            ->addTargetUserItem(
                'bpms_tasks.created_by',
                new TargetUserItem(
                    'ایجاد کننده تسک',
                    static function (self $event) {
                        return $event->task->creator;
                    }
                ),
            )
            ->addTargetUserItem(
                'bpms_workflows.workflow_manager',
                new TargetUserItem(
                    'مدیر فرآیند',
                    static function (self $event) {
                        return $event->task->workflow->manager;
                    }
                ),
            )
            ->addTargetUserItem(
                'bpms_workflows.distributionManagers',
                new TargetUserItem(
                    'مسئولان توزیع فرآیند',
                    static function (self $event) {
                        return $event->task->workflow->distributionManagers;
                    }
                ),
            )
            ->addTargetUserItem(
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
