<?php

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\DateTime;
use App\Core\Location\Entities\City;
use JetBrains\PhpStorm\NoReturn;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

class ImportUsersValidator extends EntityValidator
{

    public function hasCustomError(): bool
    {
        $users = $this->requestData['users'];
        foreach ($users as $id => $user) {
            $round = $id + 2;
            if (!empty($user['email']) && !is_valid_email($user['email'])) $messages[] = sprintf("ایمیل %s در کاربر ردیف %s مشکل دارد!", $user['email'], $round);
            if (!empty($user['mobile']) && !is_valid_mobile($user['mobile'])) $messages[] = sprintf("موبایل %s در کاربر ردیف %s مشکل دارد!", $user['mobile'], $round);
            if (!empty($user['national_code']) && !is_valid_national_code($user['national_code'])) $messages[] = sprintf("کد ملی %s در کاربر ردیف %s مشکل دارد!", $user['national_code'], $round);
            if (!empty($user['gender']) && !in_array($user['gender'], ['m', 'f', 'n'])) $messages[] = sprintf("جنیست %s در کاربر ردیف %s مشکل دارد!", $user['gender'], $round);
        }
        if (!empty($messages)) {
            $this->setError($messages);
            return true;
        }
        return false;
    }
}
