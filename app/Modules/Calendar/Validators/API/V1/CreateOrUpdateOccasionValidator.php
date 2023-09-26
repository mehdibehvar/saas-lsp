<?php

namespace App\Modules\Calendar\Validators\API\V1;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Calendar\Enums\OccasionType;
use Illuminate\Validation\Rule;

class CreateOrUpdateOccasionValidator extends EntityValidator
{
    public function rules(): array
    {
        $validOccasionType = collect(OccasionType::cases())->pluck('value')->toArray();
        return [
            'title' => 'required|string|max:100',
            'type' => ['required', Rule::in($validOccasionType)],
            'days_before_notification' => 'required|integer|min:1',
            'date' => 'required|date',
        ];
    }
}
