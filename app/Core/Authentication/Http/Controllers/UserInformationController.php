<?php

namespace App\Core\Authentication\Http\Controllers;

use App\Core\Authentication\Validators\EmailUpdateValidator;
use App\Core\Authentication\Validators\MobileUpdateValidator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use Illuminate\Http\Request;

class UserInformationController
{
    public function mobileUpdate(Request $request)
    {
        // If this condition is not checked, in case the mobile value is null, it will be changed to an empty string value
        if ($request->has('mobile')) {
            $request->merge([
                'mobile' => str_replace('+98', '0', $request->get('mobile'))
            ]);
        }
        $validator = MobileUpdateValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        /** @var User $user */
        $user = UserService::user();
        $user->mobile = $validator->get('input');
        $user->unVerifyMobile()->save();

        return JsonResponse::success('شماره موبایل موفقیت ذخیره شد.');
    }

    public function emailUpdate(Request $request)
    {
        $validator = EmailUpdateValidator::fromRequest($request->all());
        if ($validator->hasErrors()) {
            return JsonResponse::unprocessableEntity($validator->errorsForApi()[0]);
        }

        /** @var User $user */
        $user = UserService::user();
        $user->email = $validator->get('input');
        $user->unVerifyEmail()->save();

        return JsonResponse::success('ایمیل موفقیت ذخیره شد.');
    }
}
