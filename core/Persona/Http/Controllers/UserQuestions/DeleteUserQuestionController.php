<?php

namespace Core\Persona\Http\Controllers\UserQuestions;

use Core\Persona\Entities\UserQuestion;
use Core\Persona\Validators\BulkDeleteValidator;
use Illuminate\Http\Request;

class DeleteUserQuestionController
{
    public function delete($id)
    {
        // TODO: authorize
        $question = UserQuestion::query()->findOrFail($id);
        $question->delete();

        dd('پرسونا مورد نظر حذف شد.');
    }

    public function bulkDelete(Request $request)
    {
        // TODO: authorize
        $bulkValidator = BulkDeleteValidator::fromRequest($request->all());
        if ($bulkValidator->hasErrors()) {
            return $bulkValidator->errors();
        }
        $ids = $bulkValidator->get('ids');
        UserQuestion::query()
            ->whereIn('id', $ids)
            ->delete();

        dd('پرسونا های مورد نظر حذف شدند.');
    }
}
