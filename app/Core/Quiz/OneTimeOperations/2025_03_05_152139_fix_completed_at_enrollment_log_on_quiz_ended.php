<?php

use App\Core\Quiz\Entities\Answersheet;
use App\Core\Quiz\Events\QuizEnded;
use App\Modules\LMS\Enrollment\Entities\EnrollmentLog;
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

        $logs = EnrollmentLog::query()
            ->whereRelation('productItem', 'type', '=', ProductItemType::Kata)
            ->whereNull('completed_at');

        foreach ($logs->cursor() as $log) {
            $answersheet = Answersheet::query()
                ->whereRelation('quiz', 'product_item_id', '=', $log->product_item_id)
                ->where('user_id', $log->user_id)
                ->whereNotNull('ends_at')
                ->with(['quiz.productItem', 'user'])
                ->first();

            if ($answersheet && !$log->completed_at) {
                event(new QuizEnded($answersheet, $answersheet->user));
                echo '-';
            }
        }
    }
};
