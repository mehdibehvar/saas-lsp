<?php

namespace App\Modules\Survey\DTOs\Front;

use App\Core\User\Entities\User;
use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Support\Carbon;

class CreateSurveyAnwsersheetDTO
{
    private array $answers;

    public static function fromRequest(array $data): self
    {
        $createAnswersheetDTO = new self();
        $createAnswersheetDTO->answers = $data['answers'];
        return $createAnswersheetDTO;
    }

    public function getCreationData(): array
    {
        $user = User::first();
        return [
            'user_id' => $user->id,
            'answers' => $this->getAnswers(),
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
