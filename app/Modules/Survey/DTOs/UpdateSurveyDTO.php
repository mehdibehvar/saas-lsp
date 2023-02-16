<?php

namespace App\Modules\Survey\DTOs;

use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Support\Carbon;

class UpdateSurveyDTO
{
    private string $title;
    private string $slug;
    private int $type;
    private int $status;
    private string $content;
    private ?string $banner;
    private Carbon $starts_at;
    private Carbon $ends_at;
    private ?array $allowed_roles;
    private ?array $candidates;
    private ?int $max_recommendations;
    private ?int $delay_show_candidate;
    private ?int $quiz_success_percent;

    public static function fromRequest(array $data): self
    {
        $newCreateSurveyDTO = new self();
        $newCreateSurveyDTO->title = $data['title'];
        $newCreateSurveyDTO->slug = $data['slug'];
        //$newCreateSurveyDTO->type = SurveyType::tryFrom($data['type'])->toInt() ?? null;
        $newCreateSurveyDTO->status = SurveyStatus::tryFrom($data['status'])->value ?? null;
        $newCreateSurveyDTO->content = $data['content'];
        $newCreateSurveyDTO->banner = $data['banner'];
        $newCreateSurveyDTO->allowed_roles = $data['allowed_roles'] ?? null;
        $newCreateSurveyDTO->candidates = $data['candidates'] ?? null;
        $newCreateSurveyDTO->max_recommendations = $data['max_recommendations'] ?? null;
        $newCreateSurveyDTO->delay_show_candidate = $data['delay_show_candidate'] ?? null;
        $newCreateSurveyDTO->quiz_success_percent = $data['quiz_success_percent'] ?? null;
        $newCreateSurveyDTO->starts_at = Carbon::parse($data['starts_at']);
        $newCreateSurveyDTO->ends_at = Carbon::parse($data['ends_at']);
        return $newCreateSurveyDTO;
    }

    public function getUpdateData(): array
    {
        return [
            'title' => $this->getTitle(),
            'slug' => $this->getSlug(),
            //'type' => $this->getType(),
            'content' => $this->getContent(),
            'banner' => $this->getBanner(),
            'status' => $this->getStatus(),
            'allowed_roles' => $this->getAllowedRoles(),
            'starts_at' => $this->getStartsAt(),
            'ends_at' => $this->getEndsAt(),
            'max_recommendations' => $this->getMaxRecommendations(),
            'delay_show_candidate' => $this->getDelayShowCandidate(),
            'quiz_success_percent' => $this->getQuizSuccessPercent(),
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
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * @return int
     */
    public function getType(): int
    {
        return $this->type;
    }

    /**
     * @return int
     */
    public function getStatus(): int
    {
        return $this->status;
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
    public function getBanner(): ?string
    {
        return $this->banner;
    }

    /**
     * @return Carbon
     */
    public function getStartsAt(): Carbon
    {
        return $this->starts_at;
    }

    /**
     * @return Carbon
     */
    public function getEndsAt(): Carbon
    {
        return $this->ends_at;
    }

    /**
     * @return array|null
     */
    public function getAllowedRoles(): ?array
    {
        return $this->allowed_roles;
    }

    /**
     * @return array|null
     */
    public function getCandidates(): ?array
    {
        return $this->candidates;
    }
    /**
     * @return int|null
     */
    public function getMaxRecommendations(): ?int
    {
        return $this->max_recommendations;
    }

    /**
     * @return int|null
     */
    public function getDelayShowCandidate(): ?int
    {
        return $this->delay_show_candidate;
    }

    /**
     * @return int|null
     */
    public function getQuizSuccessPercent(): ?int
    {
        return $this->quiz_success_percent;
    }

}
