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

namespace App\Modules\CMS\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Validation\Rule;

class CreateHookValidator extends EntityValidator
{
    public function rules(): array
    {
        $validHookStatus = collect(HookStatus::cases())->pluck('value')->toArray();

        return [
            'title_fa'       => 'required|min:2',
            'title_en'       => 'required|min:2',
            'slug'           => 'required|unique:cms_hooks,slug',
            'persona_ids'    => 'nullable|exists:core_personas,id',
            'status'         => ['required', Rule::in($validHookStatus)],
            'description'    => 'required',
            'file'           => 'required',
            'banner'         => 'required',
            'login_required' => 'nullable|in:on',
            'fullname-field' => 'nullable|string',
            'email-field'    => 'nullable|string',
            'mobile-field'   => 'nullable|string',
            'tags'           => 'nullable|exists:core_terms,id',
            'categories'     => 'nullable|exists:core_terms,id',
            'main_category'  => 'required|exists:core_terms,id',
        ];
    }

    public function hasCustomError(): bool
    {
        if (!isset($this->requestData['email-field'])
            && !isset($this->requestData['mobile-field'])
        ) {
            $this->setError('ایمیل یا شماره تماس باید انتخاب شده باشند');

            return true;
        }

        return false;
    }
}
