<?php

namespace App\Core\BPMS\Shared\Exception\Business;

use App\Core\General\Contracts\Exceptions\BusinessException;
use BPM\Shared\Entities\Task;

class TaskApplicationException extends BusinessException
{
    public const THE_SAME_TASK_ALREADY_EXISTS = "قبلا یک تسک مشابه (%s:%s) در سیستم ثبت شده و (%s) پیگیرشه، باهاش هماهنگ باش.";
    public const COULD_NOT_UPDATE_THE_TASK = 'تسک بروزرسانی نشد';
    public const CREATE_A_SALE_WORKFLOW = 'یک فرایند فروش ایجاد کنید';

    public static function theSameTaskAlreadyExists(Task $task): self
    {
        return new self(sprintf(self::THE_SAME_TASK_ALREADY_EXISTS, $task->full_name, $task->product?->title_short, $task->owner->display_name));
    }

    public static function couldNotUpdateTheTask(): self
    {
        return new self(self::COULD_NOT_UPDATE_THE_TASK);
    }

    public static function createASaleWorkflow(): self
    {
        return new self(self::CREATE_A_SALE_WORKFLOW);
    }
}
