<?php

namespace App\Modules\Survey\DTOs;

class CreateSurveyItemDTO
{
    private string $title;
    private int $type;
    private ?string $description;
    private ?string $video;
    private ?float $score;
    private ?array $validation_rules;
    private ?array $payload;
    private ?array $options;

    public static function fromRequest(array $data): self
    {
        $newCreateSurveyItemDTO = new self();
        $newCreateSurveyItemDTO->title = $data['title'];
        $newCreateSurveyItemDTO->type = $data['type'];
        $newCreateSurveyItemDTO->description = $data['description'] ?? null;
        $newCreateSurveyItemDTO->video = $data['video'] ?? null;
        $newCreateSurveyItemDTO->score = $data['score'] ?? null;
        $newCreateSurveyItemDTO->validation_rules = $data['validation_rules'] ?? null;
        $newCreateSurveyItemDTO->payload = $data['payload'] ?? null;
        $newCreateSurveyItemDTO->options = $data['options'] ?? null;
        return $newCreateSurveyItemDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title' => $this->getTitle(),
            'type' => $this->getType(),
            'description' => $this->getDescription(),
            'video' => $this->getVideo(),
            'score' => $this->getScore(),
            'validation_rules' => $this->getValidationRules(),
            'payload' => $this->getPayload(),
            'options' => $this->getOptions(),
        ];
    }

    /**
     * @return float|null
     */
    public function getScore(): ?float
    {
        return $this->score;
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
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description;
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
    public function getPayload(): ?array
    {
        return $this->payload;
    }

    /**
     * @return array|null
     */
    public function getOptions(): ?array
    {
        return $this->options;
    }
}
