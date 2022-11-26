<?php

namespace Core\Persona\Http\Controllers\UserQuestions;

use Core\Persona\Entities\Persona;
use Core\Persona\Http\Filters\UserQuestionFilter;
use Illuminate\Http\Request;

class UserQuestionsController
{
    public function list(Request $request)
    {
        // TODO: authorize
        $pageSize = 10;
        $questions = (new UserQuestionFilter)
            ->search($request->get('s'))
            ->category($request->get('category'))
            ->paginate($pageSize);

        dd($questions);
    }

    public function editForm(Request $request, $id)
    {
        // TODO: authorize
        $persona = Persona::query()->findOrFail($id);

        dd($persona);
    }
}
