<?php

namespace App\Core\Switcher\Http\Controllers;

use App\Core\Attachment\Entities\Attachment;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Quiz\Entities\Question;
use App\Core\Quiz\Entities\Quiz;
use App\Core\Quiz\Validators\QuestionValidator;
use App\Services\Switchers\Switcher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SwitcherController
{
    public function index()
    {
        $databases = Switcher::databases()->getDatabaseList();

        return WebResponse::view('modules.core.platform.switcher.list', compact('databases'));
    }

    public function changeActiveDatabase(Request $request)
    {
        Switcher::databases()->changeActiveDatabase($request->get('database'));

        return JsonResponse::success('دیتابیس پروژه با موفقیت تغییر یافت.');
    }
}
