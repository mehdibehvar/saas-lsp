<?php

namespace Modules\Core\Http\Controllers;

use Illuminate\Http\Request;
use Modules\User\Entities\User;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;

class TeachersController
{
    private static function authorize()
    {
        // TODO: authorize
        //authorize(['manage_mentors']);
    }

    public function index(Request $request): Response
    {
        self::authorize();
        $params = [];

        if (isset($_GET['s'])) {
            $params['search'] = $_GET['s'];
        }

        $teachers = User::getTeachers($params);

        dd($teachers);
        //return ResponseFactory::view('app.education.teachers.index', compact('teachers'));
    }

    public function updateInfo(Request $request, int $teacher_id): JsonResponse
    {
        self::authorize();

        $teacher = User::query()->find($teacher_id);
        $display_name = $request->get('display_name');
        $user_login = $request->get('user_login');

        $userLoginAlreadyExists = User::query()->where('user_login', $user_login)
                ->count() && ($teacher->user_login != $user_login);
        if ($userLoginAlreadyExists) {
            dd("این نام کاربری قبلا استفاده شده است");
            //return ResponseFactory::ajax("این نام کاربری قبلا استفاده شده است");
        }

        if (mb_strlen($display_name) < 5 || strlen($user_login) < 5) {
            dd("نام فارسی و نام کاربری باید بیشتر از 5 کاراکتر باشد");
            //return ResponseFactory::ajax("نام فارسی و نام کاربری باید بیشتر از 5 کاراکتر باشد");
        }

        $teacher->display_name = $display_name;
        $teacher->user_login = $user_login;
        $teacher->save();

        dd("ذخیره شد");
        //return ResponseFactory::ajax("ذخیره شد");
    }
}
