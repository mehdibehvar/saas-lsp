<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\User\DTOs\ResumeDTO;

class SaveResumeValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'avatar_url' => 'nullable',
            'full_name' => 'nullable|string',
            'position' => 'nullable|string',
            'mobile' => 'nullable|mobile',
            'landline_number' => 'nullable|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'whatsapp' => 'nullable|string',
            'telegram' => 'nullable|string',
            'github' => 'nullable|string',
            'dribble' => 'nullable|string',
            'gitlab' => 'nullable|string',
            'linkedin' => 'nullable|string',
            'x' => 'nullable|string',
            'instagram' => 'nullable|string',
            'website' => 'nullable|string',
        ];
    }

    public function asDTO(): ResumeDTO
    {
        return new ResumeDTO($this->requestData);
    }
}
