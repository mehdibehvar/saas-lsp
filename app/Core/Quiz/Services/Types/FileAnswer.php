<?php

namespace App\Core\Quiz\Services\Types;

use App\Core\Attachment\Enums\AttachmentType;
use App\Core\Attachment\Repositories\AttachmentRepository;
use App\Core\Quiz\Entities\Answer;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Exceptions\QuizExceptions;
use App\Core\Quiz\Repositories\AnswerRepository;
use App\Core\User\Facades\UserService;

class FileAnswer implements AnswerContract
{
    public function __construct(
        private AttachmentRepository $attachmentRepository,
        private AnswerRepository $answerRepository,
    ) {
    }

    public function validate(Question $question, mixed $answer): bool
    {
        $fileData = json_decode($answer, true);

        if (empty($answer)) {
            throw QuizExceptions::invalidFileData();
        }

        if (
            ($question->payload['max_file_size'] * 1000) < $fileData['size'] ||
            ($question->payload['min_file_size'] * 1000) > $fileData['size']
        ) {
            throw QuizExceptions::invalidFileSize();
        }

        if (! in_array($fileData['extension'], $question->payload['allowed_file_formats'])) {
            throw QuizExceptions::invalidFileType();
        }

        return true;
    }

    public function normalizeAnswer(mixed $answer): ?string
    {
        $fileData = json_decode($answer, true);

        return $fileData['url'] ?? null;
    }

    public function action(Answer $answer, mixed $data): void
    {
        $data = json_decode($data, true);

        $attachmentData = [
            'entity_type' => $answer->getMorphClass(),
            'entity_id' => $answer->id,
            'url' => $data['uri'],
            'size' => $data['size'] ?? 0,
            'duration' => $data['duration'],
            'stream_service' => $data['stream_service'],
            'stream_id' => $data['stream_id'],
            'type' => AttachmentType::getTypeByName(strtoupper($data['type'])),
            'created_by' => $data['user_id'] ?? UserService::userId(),
            'payload' => json_encode($data['payload'] ?? []),
        ];

        $attachment = $this->attachmentRepository->create($attachmentData);

        $this->answerRepository->sync($answer->id, 'attachments', $attachment);
    }
}