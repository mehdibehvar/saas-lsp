<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Http\Filters\HlmsAnswerFilter;
use Illuminate\Http\Request;

class HlmsAnswersController
{
    public function list(Request $request)
    {
        $types = explode('-', $request->get('type'));
        $paginatePerPage = $request->get('p') ?? config('pagination.default_per_page');
        $answers = (new HlmsAnswerFilter)
            ->course($request->get('course'))
            ->question($request->get('question'))
            ->subscriber($request->get('subscriber'))
            ->questionType($types)
            ->orderBy('created_at', 'desc')
            ->paginate($paginatePerPage);

        $courses = Course::getForSelect();

        return WebResponse::view(
            'modules.hlms.answer.list',
            compact('answers', 'courses', 'types')
        );
    }

    public function history()
    {

    }


}
