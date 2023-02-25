<?php

namespace App\Modules\LMS\Assessment\DTOs;

use App\Modules\Assessment\Quiz\Models\AnswerSheet;
use App\Services\User\AuthService;

class QuizDTO
{
    private $questionId;
    private $productItemId;
    private $productId;
    private $question;
    private $options;
    private $correctAnswerDescription;
    private $difficultyLevel;
    private $createdAt;
    private $type;
    private $answerSheet;

    public function __construct($question)
    {
        $this->questionId = $question->id;
        $this->productItemId = $question->product_item_id;
        $this->productId = $question->product_id;
        $this->question = $question->question;
        $this->options = $question->options;
        $this->correctAnswerDescription = $question->correct_answer_description;
        $this->difficultyLevel = $question->difficulty_level;
        $this->createdAt = $question->created_at;
        $this->answerSheet = AnswerSheet::where('quiz_id', $question->product_item_id)
            ->where('user_id', AuthService::user_id())
            ->first();
        if(is_null($this->answerSheet)){
            throw new \RuntimeException('The quiz answer sheet does not exist');
        }
        $this->type = 'quiz';
    }

    /**
     * @return mixed
     */
    public function getProductItemId()
    {
        return $this->productItemId;
    }

    /**
     * @return mixed
     */
    public function getProductId()
    {
        return $this->productId;
    }

    /**
     * @return mixed
     */
    public function getQuestion()
    {
        return $this->question;
    }

    /**
     * @return mixed
     */
    public function getOptions()
    {
        return $this->options;
    }

    /**
     * @return mixed
     */
    public function getCorrectAnswerDescription()
    {
        return $this->correctAnswerDescription;
    }

    /**
     * @return mixed
     */
    public function getDifficultyLevel()
    {
        return $this->difficultyLevel;
    }

    /**
     * @return mixed
     */
    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    /**
     * @return mixed
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * @return mixed
     */
    public function getQuestionId()
    {
        return $this->questionId;
    }

    /**
     * @return AnswerSheet
     */
    public function getAnswerSheet(): AnswerSheet
    {
        return $this->answerSheet;
    }
}
