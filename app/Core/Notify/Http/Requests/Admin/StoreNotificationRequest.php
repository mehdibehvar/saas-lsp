<?php

namespace App\Core\Notify\Http\Requests\Admin;

use App\Core\Language\Entities\Language;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Core\Notify\Enums\NotificationType;

/**
 * @property string $title
 * @property string $subject
 * @property array  $messages
 * @property array  $users
 * @property string $type
 */
class StoreNotificationRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $languages = Language::query()->pluck('key')->toArray();

        $rules = [
            'title'    => ['required', 'string'],
            'subject'  => ['nullable', 'string'],
            'messages' => ['required', 'array'],
            'users'    => ['present', 'array'],
            'users.*'  => ['exists:users,id'],
            'type'     => ['required', 'string', Rule::in(array_map(
                'strtolower',
                array_column(NotificationType::cases(), 'name')
            ))],
        ];

        foreach ($languages as $language) {
            $rules['messages.' . $language] = ['required', 'string'];
        }

        if ($this->input('type') === NotificationType::EMAIL->value) {
            $rules['subject'] = ['required', 'string'];
        }

        return $rules;
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }
}
