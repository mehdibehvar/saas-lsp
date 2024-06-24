<?php

declare(strict_types=1);

namespace App\Core\User\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\OrNull;

class ImportUsersValidator extends EntityValidator
{
    private array $messages = [];

    public function hasCustomError(): bool
    {
        $users = $this->requestData;
        if ($this->hasInvalidHeader($users)) {
            $this->setError('فایل آپلود شده ستون های الزامی بر اساس فایل نمونه را ندارد لطفا بررسی کنید');

            return true;
        }

        $this->validateUsers($users);

        if (! empty($this->messages)) {
            $this->setError(implode('<br>', $this->messages));

            return true;
        }

        return false;
    }

    private function hasInvalidHeader(array $users): bool
    {
        return count($users) > 0 && ! $this->validateHeader(array_values($users)[0]);
    }

    private function validateUsers(array $users): void
    {
        foreach ($users as $id => $user) {
            $this->validateUser($user, $id + 2);
        }
    }

    private function validateHeader(array $array): bool
    {
        $requiredKeys = ['name', 'mobile', 'email'];

        foreach ($requiredKeys as $key) {
            if (! array_key_exists($key, $array)) {
                return false;
            }
        }

        return true;
    }

    private function validateUser(array $user, int $row): void
    {
        $this->validateEmail($user['email'] ?? null, $row);
        $this->validateMobile($user['mobile'] ?? null, $row);
        $this->validateGender($user['gender'] ?? null, $row);
    }

    private function validateEmail(?string $email, int $row): void
    {
        if (! empty($email) && ! is_valid_email(OrNull::stringOrNull($email))) {
            $this->messages[] = sprintf('ایمیل %s در کاربر ردیف %s نامعتبر است !', $email, $row);
        }
    }

    private function validateMobile(?string $mobile, int $row): void
    {
        if (! empty($mobile) && ! is_valid_mobile(OrNull::stringOrNull($mobile))) {
            $this->messages[] = sprintf('موبایل %s در کاربر ردیف %s نامعتبر است !', $mobile, $row);
        }
    }

    private function validateGender(?string $gender, int $row): void
    {
        if (! empty($gender) && ! in_array($gender, ['m', 'f', 'n'], true)) {
            $this->messages[] = sprintf('جنیست %s در کاربر ردیف %s مشکل نامعتبر است!', $gender, $row);
        }
    }
}
