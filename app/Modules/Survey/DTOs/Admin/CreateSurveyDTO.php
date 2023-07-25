<?php

namespace App\Modules\Survey\DTOs\Admin;

use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Support\Carbon;

class CreateSurveyDTO
{
    private string $title;
    private string $slug;
    private int $type;
    private int $status;
    private int $show_type;
    private string $content;
    private ?string $banner;
    private Carbon $starts_at;
    private Carbon $ends_at;
    private bool $required_login;
    private ?bool $auto_correct;
    private bool $is_one_time_submission;
    private ?array $allowed_roles;
    private ?array $candidates;
    private ?int $max_recommendations;
    private ?int $result_display_delay;
    private ?int $quiz_success_percent;
    private ?int $max_answer_time;
    private ?int $max_selected_candidates;

    public static function fromRequest(array $data): self
    {
        $createSurveyDTO = new self();
        $createSurveyDTO->title = $data['title'];
        $createSurveyDTO->slug = $data['slug'];
        $createSurveyDTO->type = SurveyType::tryFrom($data['type'])->toInt() ?? null;
        $createSurveyDTO->status = SurveyStatus::tryFrom($data['status'])->value ?? null;
        $createSurveyDTO->show_type = SurveyShowType::tryFrom($data['show_type'])->value ?? null;
        $createSurveyDTO->content = $data['content'];
        $createSurveyDTO->banner = $data['banner'];
        $createSurveyDTO->allowed_roles = $data['allowed_roles'] ?? null;
        $createSurveyDTO->candidates = $data['candidates'] ?? null;
        $createSurveyDTO->max_recommendations = $data['max_recommendations'] ?? null;
        $createSurveyDTO->max_selected_candidates = $data['max_selected_candidates'] ?? null;
        $createSurveyDTO->max_answer_time = $data['max_answer_time'] ?? null;
        $createSurveyDTO->result_display_delay = $data['result_display_delay'] ?? null;
        $createSurveyDTO->quiz_success_percent = $data['quiz_success_percent'] ?? null;
        $createSurveyDTO->starts_at = Carbon::parse($data['starts_at']);
        $createSurveyDTO->ends_at = Carbon::parse($data['ends_at']);
        $createSurveyDTO->required_login = $data['required_login'];
        $createSurveyDTO->auto_correct = $data['auto_correct']?? 0;;
        $createSurveyDTO->is_one_time_submission = $data['is_one_time_submission'];
        return $createSurveyDTO;
    }

    public function getCreationData(): array
    {
        return [
            'title' => $this->getTitle(),
            'slug' => $this->getSlug(),
            'type' => $this->getType(),
            'content' => $this->getContent(),
            'banner' => $this->getBanner(),
            'status' => $this->getStatus(),
            'show_type' => $this->getShowType(),
            'allowed_roles' => $this->getAllowedRoles(),
            'starts_at' => $this->getStartsAt(),
            'ends_at' => $this->getEndsAt(),
            'max_recommendations' => $this->getMaxRecommendations(),
            'max_selected_candidates' => $this->getMaxSelectedCandidates(),
            'result_display_delay' => $this->getResultDisplayDelay(),
            'quiz_success_percent' => $this->getQuizSuccessPercent(),
            'max_answer_time' => $this->getMaxAnswerTime(),
            'required_login' => $this->getRequiredLogin(),
            'auto_correct' => $this->getAutoCorrect(),
            'is_one_time_submission' => $this->getIsOneTimeSubmission(),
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
     * @return int
     */
    public function getShowType(): int
    {
        return $this->show_type;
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
    public function getMaxSelectedCandidates(): ?int
    {
        return $this->max_selected_candidates;
    }

    /**
     * @return int|null
     */
    public function getMaxAnswerTime(): ?int
    {
        return $this->max_answer_time;
    }

    /**
     * @return int|null
     */
    public function getResultDisplayDelay(): ?int
    {
        return $this->result_display_delay;
    }

    /**
     * @return int|null
     */
    public function getQuizSuccessPercent(): ?int
    {
        return $this->quiz_success_percent;
    }

    /**
     * @return bool
     */
    public function getRequiredLogin(): bool
    {
        return $this->required_login;
    }

    public function getAutoCorrect(): bool
    {
        return $this->auto_correct;
    }

    public function getIsOneTimeSubmission(): bool
    {
        return $this->is_one_time_submission;
    }
}
