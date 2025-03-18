<?php

use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Events\QuizEnded;
use App\Modules\LMS\Product\Enums\ProductItemType;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asyncronously.
     */
    protected bool $async = false;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {
        ini_set('memory_limit', '-1');
        ini_set('max_execution_time', '0');

        $lastId = 0;

        do {
            try {
                $answersheets = Answersheet::query()
                    ->select('quiz_answersheets.*')
                    ->join('quiz_quizzes', 'quiz_quizzes.id', '=', 'quiz_answersheets.quiz_id')
                    ->join('lms_product_items', 'lms_product_items.id', '=', 'quiz_quizzes.product_item_id')
                    ->join('lms_enrollment_logs', function ($join) {
                        $join->on('lms_enrollment_logs.product_item_id', '=', 'quiz_quizzes.product_item_id')
                            ->on('lms_enrollment_logs.user_id', '=', 'quiz_answersheets.user_id');
                    })
                    ->where('lms_product_items.type', '=', ProductItemType::Kata)
                    ->whereNotNull('lms_product_items.parent_id')
                    ->whereNull('lms_enrollment_logs.completed_at')
                    ->whereNotNull('quiz_answersheets.ends_at')
                    ->where('quiz_answersheets.id', '>', $lastId)
                    ->orderBy('quiz_answersheets.id')
                    ->with(['quiz.productItem', 'user'])
                    ->limit(50)
                    ->get();

                foreach ($answersheets as $answersheet) {
                    $lastId = $answersheet->id;
                    event(new QuizEnded($answersheet, $answersheet->user));
                    echo '-';
                }
            }catch (Exception $e) {
                continue;
            }
        } while ($answersheets->isNotEmpty());
    }
};
