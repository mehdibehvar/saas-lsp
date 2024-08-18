<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;

class FileAnswer implements AnswerContract
{
    private $media;

    public function __construct(
        private MediaService $mediaService,
    ) {
    }

    public function validate(Question $question, mixed $answer): bool
    {
        $this->media = $this->mediaService->showByUniqueId($answer);

        if (! $this->media) {
            throw QuizExceptions::invalidFileData();
        }

        $extension = $this->media->getExtension();
        $size = $this->media->getSize();

        if (
            (($question->payload['max_file_size'] ?? 0) * 1000) < $size ||
            (($question->payload['min_file_size'] ?? 0) * 1000) > $size
        ) {
            throw QuizExceptions::invalidFileSize();
        }

        if (! in_array($extension, $question->payload['allowed_file_formats'] ?? [])) {
            throw QuizExceptions::invalidFileType();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): array
    {
        return [$this->media->getUrl()];
    }

    public function action(Answer $answer, mixed $data): void
    {
        $this->mediaService->assignToModel(new AssignMediaToModelDTO(
            uniqueId: $data,
            entityId: $answer->id,
            entityType: $answer->getMorphClass(),
        ));
    }
}
