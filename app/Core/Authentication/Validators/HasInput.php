<?php

namespace App\Core\Authentication\Validators;

use App\Core\User\Entities\User;
use Illuminate\Http\Response as HttpResponse;

trait HasInput
{
    public function hasCustomError(): bool
    {
        $input = $this->get('input');
        $userLoginFields = get_user_login_fields();

        if (count($userLoginFields) == 1 && in_array('email', $userLoginFields) && !is_valid_email($input)) {
            $this->setError('شما تنها به وسیله ایمیل می‌توانید وارد شوید!');
            return true;
        }

        if (count($userLoginFields) == 1 && in_array('mobile', $userLoginFields) && !is_valid_mobile($input)) {
            $this->setError('شما تنها به وسیله موبایل می‌توانید وارد شوید!');
            return true;
        }

        if (in_array('email', $userLoginFields) && is_valid_email($input)) {
            if (User::query()->where('email', '=', $input)->exists()) {
                return false;
            }
        }

        if (in_array('mobile', $userLoginFields) && is_valid_mobile($input)) {
            if (User::query()->where('mobile', '=', $input)->exists()) {
                return false;
            }
        }

        if (in_array('username', $userLoginFields) || in_array('national_code', $userLoginFields)) {
            if (User::query()->where('username', '=', $input)
                ->orWhere('national_code', '=', $input)->exists()) {
                return false;
            }
        }
        $this->setStatusCode(HttpResponse::HTTP_FORBIDDEN);
        $this->setError('شما در سایت عضو نیستید ابتدا در سایت عضو شوید.');
        return true;
    }

    public function attributes(): array
    {
        return [
            'input' => auth_label(),
        ];
    }
}
