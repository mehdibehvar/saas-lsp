<?php

namespace App\Modules\HLMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class SubscriptionValidator extends EntityValidator
{
    public function rules(): array
    {
        $subscription = request()->route('subscription');

        return [
            'user_id' => 'required|exists:users,id',
            'course_id' => [
                'required', 'exists:hlms_courses,id',
                Rule::unique('hlms_subscriptions')->where('user_id', $this->get('user_id'))
                    ->ignore($subscription->id ?? null)
            ],
            'pay_amount' => 'required|numeric',
            'payload' => 'nullable',
            'is_active' => 'nullable|in:on',
        ];
    }
}
