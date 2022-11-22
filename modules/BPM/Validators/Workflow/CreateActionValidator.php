<?php

namespace Modules\BPM\Validators\Workflow;

use Modules\BPM\Enums\ActionType;
use Modules\BPM\Enums\EventType;
use Services\Contracts\RequestValidator;

class CreateActionValidator extends RequestValidator
{
	public function hasErrors(): bool
    {
        $validation = $this->validator::make($this->requestData, [
            'event' => 'required',
            'action' => 'required',
            'template' => 'required|exists:notification_tempaltes,id',
            'sendTo' => 'required',
        ]);

        if($validation->fails()){
            $this->errors += $validation->errors()->all();

            return true;
        }

        if(!EventType::tryFrom($this->requestData['event'])){
            $this->errors += ['رویداد به درستی وارد نشده است'];

            return true;
        }

        if(!ActionType::tryFrom($this->requestData['action'])){
            $this->errors += ['اقدامک به درستی وارد نشده است'];

            return true;
        }

        return false;
	}
}
