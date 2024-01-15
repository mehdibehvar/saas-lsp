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
use App\Modules\CMS\Enums\HookDownloadType;
use App\Modules\CMS\Enums\HookStatus;
use Illuminate\Validation\Rule;

class UpdateHookValidator extends EntityValidator
{
    public function rules(): array
    {
        $validHookStatus  = collect(HookStatus::cases())->pluck('value')->toArray();
        $hookDownloadType = collect(HookDownloadType::cases())->pluck('value')->toArray();

        return [
            'title_fa'           => 'required|min:3',
            'title_en'           => 'required|min:3',
            'slug'               => ['required', Rule::unique('cms_hooks', 'slug')->ignore($this->requestData['id'])],
            'persona_ids'        => 'nullable|exists:core_personas,id',
            'status'             => ['required', Rule::in($validHookStatus)],
            'description'        => 'nullable',
//            'short_description'  => 'nullable|max:200',
            'file'               => 'nullable',
            'banner'             => 'nullable',
            'login_required'     => 'nullable|in:on',
            'hook_download_type' => ['required', Rule::in($hookDownloadType)],
            'fullname-field'     => 'nullable|string',
            'email-field'        => 'required_without:mobile-field|nullable|string',
            'mobile-field'       => 'required_without:email-field|nullable|string',
            'tags'               => 'nullable|exists:core_terms,id',
            'categories'         => 'nullable|exists:core_terms,id',
            'main_category'      => 'required|exists:core_terms,id',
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

        if(isset($this->requestData['short_description']) && mb_strlen($this->requestData['short_description']) > 200){
            $this->setError('توضیحات کوتاه نباید بیشتر از 200 کاراکتر داشته باشد.');

            return true;
        }

        return false;
    }
}
