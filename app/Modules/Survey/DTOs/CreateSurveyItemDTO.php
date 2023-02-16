<?php

namespace App\Modules\Survey\DTOs;

class CreateSurveyItemDTO
{
    private string $title;
    private int $type;
    private string $content;
    private ?string $video;
    private ?array $validation_rules;
    private ?array $options;

    public static function fromRequest(array $data): self
    {
        $newCreateSurveyItemDTO = new self();
        $newCreateSurveyItemDTO->title = $data['title'];
        $newCreateSurveyItemDTO->type = $data['type'];
        $newCreateSurveyItemDTO->content = $data['content']??null;
        $newCreateSurveyItemDTO->video = $data['video']??null;
        $newCreateSurveyItemDTO->validation_rules = $data['validation_rules'] ?? null;
        $newCreateSurveyItemDTO->options = $data['options'] ?? null;
        return $newCreateSurveyItemDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title' => $this->getTitle(),
            'type' => $this->getType(),
            'content' => $this->getContent(),
            'video' => $this->getVideo(),
            'validation_rules' => $this->getValidationRules(),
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
     * @return int
     */
    public function getType(): int
    {
        return $this->type;
    }

    /**
     * @return string
     */
    public function getContent(): string
    {
        return $this->content;
    }

    /**
     * @return string|null
     */
    public function getVideo(): ?string
    {
        return $this->video;
    }

    /**
     * @return array|null
     */
    public function getValidationRules(): ?array
    {
        return $this->validation_rules;
    }

    /**
     * @return array|null
     */
    public function getOptions(): ?array
    {
        return $this->options;
    }
}
