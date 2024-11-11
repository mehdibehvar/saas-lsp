<?php

namespace App\Core\Quiz\Http\Transformers;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\Quiz\Enums\QuestionType;
use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class QuizManagerTransformer extends BaseResourceTransformer
{
    public function __construct(Request $request, object|array $resource, private Collection $questions)
    {
        parent::__construct($request, $resource);
    }

    public function transform(): array
    {
        return [
            'quiz' => $this->resource,
            'page_title' => $this->productItem->product->title.' ('.$this->productItem->title.')',
            'media' => $this->getMedia(),
            'questions_count' => $this->questions->count(),
            'questions_sum_max_point' => $this->questions->sum('max_point'),
            'question_type_items' => $this->getQuestionTypeItem(),
            'questions' => $this->questions
        ];
    }

    private function getMedia()
    {
        $media = null;
        if ($this->productItem) {
            $media = MediaTransformUtility::handle($this->productItem, MediaCollectionEnum::VIDEO, MediaTransformTypeEnum::VIDEO);
        }

        return $media;
    }

    private function getQuestionTypeItem(): array
    {
        return QuestionType::items($this->type);
    }
}
