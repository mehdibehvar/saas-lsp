<?php

namespace App\Modules\LMS\Assessment\DTOs;

class KataDTO
{
    private int $questionId;
    private int $productItemId;
    private int $productId;
    private $questions;
    private $answerTime;
    private bool $hasScore;
    private int $maxScore;
    private bool $isActive;
    private int $createdBy;
    private string $type;

    public function __construct($kata)
    {
        $this->questionId = $kata->id;
        $this->productItemId = $kata->product_item_id;
        $this->productId = $kata->product_id;
        $this->questions = $kata->questions;
        $this->answerTime = $kata->answer_time;
        $this->hasScore = $kata->has_score;
        $this->maxScore = $kata->max_score;
        $this->isActive = $kata->is_active;
        $this->createdBy = $kata->created_by;
        $this->type = 'kata';
    }

    public function getQuestionId()
    {
        return $this->questionId;
    }

    public function getProductItemId()
    {
        return $this->productItemId;
    }

    public function getProductId()
    {
        return $this->productId;
    }

    public function getQuestions()
    {
        return $this->questions;
    }

    public function getAnswerTime()
    {
        return $this->answerTime;
    }

    public function getHasScore()
    {
        return $this->hasScore;
    }

    public function getMaxScore()
    {
        return $this->maxScore;
    }

    public function getIsActive()
    {
        return $this->isActive;
    }

    public function getCreatedBy()
    {
        return $this->createdBy;
    }

    public function getType(): string
    {
        return $this->type;
    }
}
