<?php

namespace App\Core\BPMS\Shared\Validators\Tasks;

use App\Core\General\Contracts\EntityValidator;
use App\Core\BPMS\Shared\Enums\TaskPriority;

class UpdateTaskValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'user_id' => 'required|numeric',
            'owner_id' => 'required|exists:users,id',
            'next_action_date' => 'required|date',
            'priority' => 'required',
            'full_name' => 'required',
            'mobile' => 'required|mobile|unique:users,mobile,' . $this->requestData['user_id'],
            'email' => 'required|email|unique:users,email,' . $this->requestData['user_id'],
            'description' => 'nullable|string',
        ];
    }

    public function hasCustomError(): bool
    {
       if(!TaskPriority::tryFrom($this->requestData['priority'])){
           $this->setError('اولویت انتخاب شده نامعتبر است.');
           return true;
       }

       return false;
    }
}
