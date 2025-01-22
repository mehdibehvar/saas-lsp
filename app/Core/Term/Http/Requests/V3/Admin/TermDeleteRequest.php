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

namespace App\Core\Term\Http\Requests\V3\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Term Delete Request Validation.
 *
 * Handles validation rules for deleting terms with optional
 * recursive deletion of child terms.
 *
 * @author Behnam Moradi
 */
class TermDeleteRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed> Array of validation rules
     *
     * @author Behnam Moradi
     */
    public function rules(): array
    {
        return [
            'deleteChildren' => ['nullable', 'boolean'],
        ];
    }
}
