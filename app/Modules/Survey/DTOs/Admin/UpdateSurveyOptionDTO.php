<?php

namespace App\Modules\Survey\DTOs\Admin;

class UpdateSurveyOptionDTO
{
    private string $title;
    private ?bool $is_correct;
    private ?string $image;
    private ?array $candidates_values;

    public static function fromRequest(array $data): self
    {
        return self::extracted($data);
    }

    public static function fromCollection(array $data): self
    {
        return self::extracted($data);
    }

    /**
     * @param array $data
     * @return UpdateSurveyOptionDTO
     */
    public static function extracted(array $data): UpdateSurveyOptionDTO
    {
        $updateSurveyOptionDTO = new self();
        $updateSurveyOptionDTO->title = $data['title'];
        $updateSurveyOptionDTO->is_correct = $data['is_correct'] ?? null;
        $updateSurveyOptionDTO->image = $data['image'] ?? null;
        $updateSurveyOptionDTO->candidates_values = $data['candidates_values'] ?? null;
        return $updateSurveyOptionDTO;
    }

    public function getUpdateData(): array
    {
        return [
            'title' => $this->getTitle(),
            'is_correct' => $this->getIsCorrect(),
            'image' => $this->getImage(),
            'candidates_values' => $this->getCandidatesValues(),
        ];
    }

    /**
     * @return string
     */
    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @return bool|null
     */
    public function getIsCorrect(): ?bool
    {
        return $this->is_correct;
    }

    /**
     * @return string|null
     */
    public function getImage(): ?string
    {
        return $this->image;
    }

    /**
     * @return array|null
     */
    public function getCandidatesValues(): ?array
    {
        return $this->candidates_values;
    }

}
