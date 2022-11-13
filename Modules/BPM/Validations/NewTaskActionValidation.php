<?php

namespace Modules\BPM\Validations;

use Illuminate\Support\Facades\Validator;
use Services\Validation\Validation;

class NewTaskActionValidation implements Validation
{
    private array $requestData = [];

    public static function fromRequest(array $data)
    {
        $newTaskActionValidation = new self();
        $newTaskActionValidation->requestData = $data;
        return $newTaskActionValidation;
    }

    public function hasErrors()
    {
        $validation = Validator::make($this->requestData, [
            'actionType' => 'nullable|string',
            'product_ids' => 'required',
            'owner' => 'required|numeric',
            'fullname' => 'required|fullname',
            'mobile' => 'required|mobile',
            'email' => 'required|email',
            'result' => 'required|string|min:10',
            'need_tracking' => 'nullable|datetime',
            'next_action_date' => 'required_without:need_tracking|datetime',
            'failure_reason' => 'required|string',
        ]);
        $actionType = $request->get('actionType') ? ActionType::from($request->get('actionType')) : '';
        $product_id = $request->get('product_ids')[0] ?? null;

        if (!$actionType instanceof ActionType)
            return ResponseFactory::ajax('شروع تماس نامعتبر است', 403);

        if ($oldTask instanceof Task)
            return ResponseFactory::ajax("قبلا یک تسک مشابه ({$oldTask->full_name}:{$oldTask->product->title_short}) در سیستم ثبت شده و {$oldTask->owner->display_name} پیگیرشه. باهاش هماهنگ باش", 403);

        if ($need_tracking) {
            if (Carbon::now()->gt(Carbon::parse($next_action_date)))
                return ResponseFactory::ajax('تاریخ پیگیری بعدی در گذشته تنظیم شده است', 403);
        }
    }

    public function errors()
    {
        // TODO: Implement errors() method.
    }

    public function get(string $key): mixed
    {
        // TODO: Implement get() method.
    }

    public function all(): array
    {
        // TODO: Implement all() method.
    }
}
