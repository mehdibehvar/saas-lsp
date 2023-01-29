<?php

namespace Modules\LMS\Validators\Product;

use Core\Contracts\EntityValidator;
use Modules\LMS\DTOs\UpdateProductDTO;

class UpdateProductValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'title' => 'required|string',
            'slug' => 'required|string',
            'category_id' => 'required',
            'price' => 'required|integer|min:0',
            'teacher_id' => 'required',
            'teacher_share' => 'required|integer|min:0',
        ];
    }

    public function asDTO(): UpdateProductDTO
    {
        return UpdateProductDTO::fromRequest($this->all());
    }
}
