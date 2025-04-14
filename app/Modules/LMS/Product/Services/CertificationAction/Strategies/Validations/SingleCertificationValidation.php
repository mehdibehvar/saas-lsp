<?php

declare(strict_types=1);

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

namespace App\Modules\LMS\Product\Services\CertificationAction\Strategies\Validations;

use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;
use Illuminate\Validation\Rules\Enum;

class SingleCertificationValidation extends AbstractValidation
{
    public function rules(): array
    {
        if (! $this->isStore) {
            return [];
        }

        $table = (new Enrollment())->getTable();
        return [
            'enrollment_id' => ['required', "exists:$table,id"],
            'type' => ['required', new Enum(CertificationType::class)],
            'level' => ['required', new Enum(CertificationLevel::class)],
            'duration_hours' => ['nullable', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [];
    }

    public function attributes(): array
    {
        return [
            'enrollment_id' => 'شناسه دانشجو',
            'type' => 'نوع مدرک',
            'level' => 'سطح مدرک',
            'duration_hours' => 'طول دوره',
        ];
    }
}
