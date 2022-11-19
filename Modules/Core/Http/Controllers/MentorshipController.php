<?php

namespace Modules\Core\Http\Controllers;

use App\Core\Http\ResponseFactory;
use Illuminate\Http\Request;
use Modules\Core\Entities\Mentor;
use Modules\Core\Enums\Level;
use Modules\Product\Entities\Product;
use Modules\User\Entities\User;
use Symfony\Component\HttpFoundation\JsonResponse;

class MentorshipController
{
    private static function authorize()
    {
        // TODO: authorize
        //authorize(['manage_mentors']);
    }

    public function index(Request $request)
    {
        self::authorize();

        $query = Mentor::query();
        if ($request->query->has('s') && ($s = $request->query->get('s'))) {
            $query->whereIn(
                'user_id',
                User::query()
                    ->where('display_name', 'LIKE', "%$s%")
                    ->orWhere('user_email', 'LIKE', "%$s%")
                    ->pluck('ID')
            );
        }
        $mentors = $query->get();

        dump($mentors);
        //return ResponseFactory::view('app.education.mentors.index', compact('mentors'));
    }

    public function changeLevel(Request $request, int $id)
    {
        self::authorize();
        $mentor = Mentor::query()->findOrFail($id);
        // TODO: check from string.
        $level = Level::from_string($request->get('level'));
        $mentor->changeLevel($level)->save();

        dump("سطح منتور تغییر پیدا کرد.");
        //return ResponseFactory::ajax("سطح منتور تغییر پیدا کرد.");
    }

    public function setAssistant(Request $request, int $id)
    {
        self::authorize();

        $mentor = Mentor::query()->findOrFail($id);
        $is_assistant = $request->get('is_assistant');

        if (! in_array($is_assistant, [0, 1])) {
            dd("مقدایر درخواست نامعتبر است");
        }

        $mentor->setAssistant($is_assistant)->save();

        if ($is_assistant) {
            dd("منتور به دستیار استاد تبدیل شد");
            //return ResponseFactory::ajax("منتور به دستیار استاد تبدیل شد");
        }

        dd("دستیاری منتور برداشته شد");
        //return ResponseFactory::ajax("دستیاری منتور برداشته شد");
    }

    public function delete(Request $request, int $id)
    {
        self::authorize();

        $mentor = Mentor::query()->findOrFail($id);
        $mentor->delete();

        dd("منتور حذف شد");
        //return ResponseFactory::ajax("منتور حذف شد");
    }

    public function updateUserLogin(Request $request, int $id): JsonResponse
    {
        self::authorize();
        $mentor = Mentor::query()->find($id)->user;
        $user_login = $request->get('user_login');

        $userLoginAlreadyExists = User::query()->where('user_login', $user_login)
                ->count() && ($mentor->user_login != $user_login);
        if ($userLoginAlreadyExists) {
            dd("این نام کاربری قبلا استفاده شده است");
            //return ResponseFactory::ajax("این نام کاربری قبلا استفاده شده است");
        }

        if (strlen($user_login) < 5) {
            dd("نام کاربری باید بیشتر از 5 کاراکتر باشد");
            //return ResponseFactory::ajax("نام کاربری باید بیشتر از 5 کاراکتر باشد");
        }

        $mentor->user_login = $user_login;
        $mentor->save();

        dd("ذخیره شد");
        //return ResponseFactory::ajax("ذخیره شد");
    }

    /**
     * @throws \Modules\Core\Exceptions\MentorshipException
     */
    public function assign(Request $request)
    {
        self::authorize();

        $user = User::query()->findOrFail($request->get('user_id')[0]);
        $product = Product::query()->findOrFail($request->request->get('product_id')[0]);

        // TODO: check from string.
        $level = Level::from_string($request->request->get('level')[0]);
        $is_assistant = $request->request->get('is_assistant') ?? 0;
        $mentor = Mentor::new($user, $product, $level, $is_assistant);
        $mentor->save();

        dd("منتور با موفقیت اضافه شد");
        //return ResponseFactory::ajax("منتور با موفقیت اضافه شد");
    }
}
