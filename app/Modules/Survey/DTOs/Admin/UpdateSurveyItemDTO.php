<?php

namespace App\Modules\Survey\DTOs\Admin;

class UpdateSurveyItemDTO
{
    private string $title;
    private int $type;
    private ?string $description;
    private ?string $video;
    private ?float $score;
    private ?int $ord;
    private ?array $validation_rules;
    private ?array $payload;
    private ?array $options;

    public static function fromRequest(array $data): self
    {
        $updateSurveyItemDTO = new self();
        $updateSurveyItemDTO->title = $data['title'];
        $updateSurveyItemDTO->type = $data['type'];
        $updateSurveyItemDTO->description = $data['description'] ?? null;
        $updateSurveyItemDTO->video = $data['video'] ?? null;
        $updateSurveyItemDTO->score = $data['score'] ?? 0;
        $updateSurveyItemDTO->ord = $data['ord'] ?? null;
        $updateSurveyItemDTO->validation_rules = $data['validation_rules'] ?? null;
        $updateSurveyItemDTO->payload = $data['payload'] ?? null;
        $updateSurveyItemDTO->options = $data['options'] ?? null;
        return $updateSurveyItemDTO;
    }

    public function getUpdateData(): array
    {
        return [
            'title' => $this->getTitle(),
            'type' => $this->getType(),
            'description' => $this->getDescription(),
            'video' => $this->getVideo(),
            'score' => $this->getScore(),
            'ord' => $this->getOrd(),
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

    /**
     * @return int|null
     */
    public function getOrd(): ?int
    {
        return $this->ord;
    }
}
