<?php

namespace App\Core\Quiz\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\Media\DTOs\AssignMediaToModelDTO;
use App\Core\Media\Services\Contracts\MediaService;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Validators\QuestionValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class QuestionController
{
    public function __construct(
        private readonly MediaService $mediaService
    )
    {

    }

    public function getForSelect(Request $request)
    {
        $entityType = $request->get('et');
        $searchKey = $request->get('s');
        $questions = Question::query()
            ->whereHas('quiz', function (Builder $query) use ($entityType) {
                $query->where('entity_type', '=', $entityType);
            })
            ->when($searchKey, function (Builder $query) use ($searchKey) {
                $query->where('question', 'LIKE', "%$searchKey%");
            })
            ->get(['question', 'id']);

        return JsonResponse::success('', ['data' => $questions]);
    }

    public function createOrUpdate(Request $request, Quiz $quiz, Question $question)
    {
        $validator = QuestionValidator::validateOrFail($request->all());
        $data = $validator->only([
            'max_point', 'group', 'answer_description',
            'type', 'question', 'payload', 'is_survey',
            'media', 'difficulty_level', 'do_shared', 'unique_id'
        ]);

        $question->quiz_id = $quiz->id;
        $question->type = $data['type'];
        $question->question = $data['question'];
        $question->group = $data['group'] ?? null;
        $question->media = $data['media'] ?? null;
        $question->answer_description = $data['answer_description'] ?? null;
        // [OptionsShape([['text' => 'string', 'is_correct' => 0|1], ...])]
        $question->payload = $data['payload'] ?? null;
        $question->is_survey = isset($data['is_survey']);
        $question->difficulty_level = !$question->is_survey ? ($data['difficulty_level'] ?? null) : null;
        $question->max_point = !$question->is_survey ? $data['max_point'] : 0;
        $question->do_shared = isset($data['do_shared']);
        $question->save();

        if (isset($data['unique_id'])) {
            $this->mediaService->assignToModel(new AssignMediaToModelDTO(
                uniqueId: $data['unique_id'],
                entityId: $question->id,
                entityType: $question->getMorphClass(),
            ));
        }
//        $fileData = json_decode($validator->get('file'), true);
//        $attachment = Attachment::createOrUpdate($fileData);
//        $question?->attachments()->sync($attachment);

        return JsonResponse::success('سوال با موفقیت ذخیره شد.');
    }

    public function delete(Question $question)
    {
        $question->delete();

        return JsonResponse::success('سوال با موفقیت حذف شد.');
    }
}
