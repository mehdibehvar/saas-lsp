<?php

namespace App\Core\Quiz\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\Quiz\Enums\QuizType;
use App\Modules\LMS\Product\Entities\ProductItem;

class QuizManagerValidator extends EntityValidator
{
    public function rules(): array
    {
        $table = (new ProductItem())->getTable();

        return [
            'product_item_id' => "nullable|numeric|exists:$table,id",
            'is_wrapper' => 'nullable|in:0,1',
            'type' => 'nullable|in:' . implode(',', array_column(QuizType::cases(), 'value')),
        ];
    }
}
