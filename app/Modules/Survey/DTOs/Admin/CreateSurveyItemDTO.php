<?php

namespace App\Modules\Survey\DTOs\Admin;

class CreateSurveyItemDTO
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
        $createSurveyItemDTO = new self();
        $createSurveyItemDTO->title = $data['title'];
        $createSurveyItemDTO->type = $data['type'];
        $createSurveyItemDTO->description = $data['description'] ?? null;
        $createSurveyItemDTO->video = $data['video'] ?? null;
        $createSurveyItemDTO->score = $data['score'] ?? 0;
        $createSurveyItemDTO->ord = $data['ord'] ?? null;
        $createSurveyItemDTO->validation_rules = $data['validation_rules'] ?? null;
        $createSurveyItemDTO->payload = $data['payload'] ?? null;
        $createSurveyItemDTO->options = $data['options'] ?? null;
        return $createSurveyItemDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title' => $this->getTitle(),
            'type' => $this->getType(),
            'description' => $this->getDescription(),
            'video' => $this->getVideo(),
            'score' => $this->getScore(),
            'ord'=> $this->getOrd(),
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
