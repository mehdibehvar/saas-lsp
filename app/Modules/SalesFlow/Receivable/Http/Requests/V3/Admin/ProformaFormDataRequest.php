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

namespace App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin;

use App\Http\Requests\BaseRequest;

class ProformaFormDataRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'mobile' => 'required|mobile',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'mobile' => $this->route('mobile'),
        ]);
    }
}
