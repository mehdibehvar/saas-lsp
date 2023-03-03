<?php

namespace App\Modules\Survey\DTOs\Front;

use App\Core\User\Entities\User;
use App\Modules\Survey\Enums\SurveyAnswersheetType;
use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Support\Carbon;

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
