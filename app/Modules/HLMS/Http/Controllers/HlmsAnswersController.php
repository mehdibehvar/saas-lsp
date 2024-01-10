<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Http\Filters\HlmsAnswerFilter;
use Illuminate\Http\Request;

class HlmsAnswersController
{
    public function list(Request $request)
    {
        $types   = explode('-', $request->get('type'));
        $answers = (new HlmsAnswerFilter())
            ->course($request->get('course'))
            ->question($request->get('question'))
            ->subscriber($request->get('subscriber'))
            ->questionType($types)
            ->orderByDesc('created_at')
            ->paginate($request->get('p', config('pagination.default_per_page')))
        ;

        $courses = Course::getForSelect();

        return WebResponse::view(
            'modules.hlms.answer.list',
            compact('answers', 'courses', 'types')
        );
    }
}
