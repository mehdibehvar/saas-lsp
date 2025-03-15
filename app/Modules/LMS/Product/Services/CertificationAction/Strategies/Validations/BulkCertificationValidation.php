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

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Enums\CertificationLevel;
use App\Modules\LMS\Product\Enums\CertificationType;
use Illuminate\Validation\Rules\Enum;

class BulkCertificationValidation extends AbstractValidation
{
    public function rules(): array
    {
        $productTable = (new Product())->getTable();
        if ($this->isStore) {
            return [
                'type' => ['required', new Enum(CertificationType::class)],
                'level' => ['required', new Enum(CertificationLevel::class)],
                'duration_hours' => ['required', 'min:0'],
                'progress_percent' => ['required', 'min:0', 'max:100'],
                'product_id' => ['required', "exists:$productTable,id"],
                'sure' => ['required', 'in:true'],
            ];
        }

        return [
            'product_id' => ['required', "exists:$productTable,id"],
            'progress_percent' => ['required', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'sure' => 'برای انجام این کار لازم است گزینه اطمینان از صدور دسته‌جمعی مدارک را انتخاب کنید.',
        ];
    }

    public function attributes(): array
    {
        return [
            'product_id' => 'دوره',
            'type' => 'نوع مدرک',
            'level' => 'سطح مدرک',
            'duration_hours' => 'طول دوره',
            'progress_percent' => 'درصد مشاهده دوره',
        ];
    }
}
