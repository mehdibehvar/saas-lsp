<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;

class DescriptiveAnswer implements AnswerContract
{
    public function __construct(
        private MediaService $mediaService,
    ) {
    }

    public function validate(Question $question, mixed $answer): bool
    {
        $rawString = str_replace(array("\r", "\n", "\t", "&nbsp;"), ' ', stripcslashes(strip_tags($answer)));

        $wordCount = str_word_count($rawString, 0, 'ابپتثجچحخدذرزژسشصضطظعغفقکگلمنوهی');

//        $maxWords = $question->payload['max_words'] ?? 0;
        $minWords = $question->payload['min_words'] ?? 0;

        if (/*$wordCount > $maxWords ||*/ $wordCount < $minWords) {
            throw QuizExceptions::invalidWordCount();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): array
    {
        return [$answer];
    }

    public function action(Answer $answer, mixed $data): void
    {
        logger('DescriptiveAnswer action', [$data]);
        $this->mediaService->assignToModel(new AssignMediaToModelDTO(
            uniqueId: $data,
            entityId: $answer->id,
            entityType: $answer->getMorphClass(),
        ));
    }
}
