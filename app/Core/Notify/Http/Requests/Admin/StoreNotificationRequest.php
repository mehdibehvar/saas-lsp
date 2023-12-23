<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Core\Notify\Http\Requests\Admin;

use App\Core\Language\Entities\Language;
use App\Core\Notify\Enums\NotificationType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
