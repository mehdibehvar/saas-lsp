<?php

namespace App\Core\Quiz\Http\Transformers;

use App\Http\Resources\BaseResourceTransformer;

class QuizListTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        return [
            'title' => $this->productItem->title,
            'subtitle' => $this->productItem->product->title,
            'subtitle_page_link' => route('lms.product.editor', ['slug' => $this->productItem->product->slug]),
            'questions_count' => $this->questions_count,
            'question_page_link' => route('core.quiz.manager', [
                'product_item_id' => $this->product_item_id,
                'type' => $this->type,
                'is_wrapper' => $this->is_wrapper
            ]),
            'answersheets_count' => $this->answersheets_count,
            'answersheets_no_correction_count' => $this->answersheets_no_correction_count,
            'answersheet_page_link' => route('core.quiz.answersheet.list', ['quiz_id' => $this->id, 'product_item_id' => $this->product_item_id, 'menu' => 'lms']),
            'type_in_persian' => $this->type->toPersian(),
            'questions_sum_max_point' => $this->max_point ?? 0,
            'answersheets_avg_point' => $this->answersheets_sum_point ? round($this->answersheets_sum_point / $this->answersheets_count, 1) : 0,
        ];
    }
}
