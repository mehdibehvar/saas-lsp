<?php

namespace App\Modules\Survey\DTOs\Front;

use App\Modules\Survey\Enums\SurveyAnswersheetType;

class UpdateSurveyAnwsersheetDTO
{
    private array $answers;

    public static function fromRequest(array $data): self
    {
        $createAnswersheetDTO = new self();
        $createAnswersheetDTO->answers = $data['answers'];
        return $createAnswersheetDTO;
    }

    public function getUpdateData(): array
    {
        return [
            'answers' => $this->getAnswers(),
            'status' => SurveyAnswersheetType::SurveyComplete->value,
            'ends_at' => now(),
        ];
    }

    /**
     * @return array
     */
    public function getAnswers(): array
    {
        return $this->answers;
    }

}
