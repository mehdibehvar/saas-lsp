<?php

namespace App\Core\Mentor\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\Mentor\Entities\Mentor;
use App\Core\Mentor\Enums\Level;
use App\Core\Mentor\Http\Filters\MentorshipFilter;
use App\Core\Mentor\Validators\SetAssistantValidator;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MentorshipController extends Controller
{
    public function index(Request $request)
    {
        $mentors = (new MentorshipFilter)
            ->search($request->get('s'))
            ->paginate(config('pagination.default_per_page'));

        return WebResponse::appView('module.lms.mentor.list', compact('mentors'));
    }

    public function changeLevel(Request $request, User $user)
    {
        $level = Level::from($request->get('level'));
        $user->changeLevel($level)->save();

        return JsonResponse::success("سطح منتور تغییر پیدا کرد.");
    }

    public function setAssistant(Request $request, User $user)
    {
        $setAssistantValidator = SetAssistantValidator::validateOrFail($request->all());

        $user->setAssistant($setAssistantValidator->get('is_assistant'))->save();

        if ($setAssistantValidator->get('is_assistant')) {
            return JsonResponse::success('منتور به دستیار استاد تبدیل شد');
        }

        return JsonResponse::success('دستیاری منتور برداشته شد');
    }

    public function delete(Request $request, User $user)
    {
        $user->delete();

        return JsonResponse::success("منتور حذف شد");
    }

    public function updateUserLogin(Request $request, User $user)
    {
        $user_login = $request->get('user_login');

        $userLoginAlreadyExists = User::query()->where('user_login', $user_login)
                ->count() && ($mentor->user_login != $user_login);
        if ($userLoginAlreadyExists) {
            dd("این نام کاربری قبلا استفاده شده است");
            //return JsonResponse::ajax("این نام کاربری قبلا استفاده شده است");
        }

        if (strlen($user_login) < 5) {
            dd("نام کاربری باید بیشتر از 5 کاراکتر باشد");
            //return JsonResponse::ajax("نام کاربری باید بیشتر از 5 کاراکتر باشد");
        }

        $mentor->user_login = $user_login;
        $mentor->save();

        dd("ذخیره شد");
        //return JsonResponse::ajax("ذخیره شد");
    }

    public function assign(Request $request)
    {
        $user = User::query()->findOrFail($request->get('user_id')[0]);
        $product = Product::query()->findOrFail($request->request->get('product_id')[0]);

        // TODO: check from string.
        $level = Level::from_string($request->request->get('level')[0]);
        $is_assistant = $request->request->get('is_assistant') ?? 0;
        $mentor = Mentor::new($user, $product, $level, $is_assistant);
        $mentor->save();

        dd("منتور با موفقیت اضافه شد");
        //return JsonResponse::ajax("منتور با موفقیت اضافه شد");
    }
}
