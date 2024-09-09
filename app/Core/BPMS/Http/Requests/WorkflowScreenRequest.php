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

namespace App\Core\BPMS\Http\Requests;

use App\Http\Requests\BaseRequest;

class WorkflowScreenRequest extends BaseRequest
{
    public function rules(): array
    {
        return [
            'failureReason' => 'nullable|exists:bpms_workflow_failure_reasons,id',
            'entity_type'   => 'nullable|string|in:lms_products,hlms_courses,shop_products,survey_items',
        ];
    }

    public function attributes(): array
    {
        return [
            'entity_type' => 'محصول',
        ];
    }
}
