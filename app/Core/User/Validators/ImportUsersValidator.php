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
    private array $cities;

    public function __construct()
    {
        parent::__construct();
        $this->cities = City::all()->pluck('name', 'id')->toArray();
    }

    public function rules(): array
    {
        return [
            'file' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        $users = $this->getUploadedUsers();
        foreach ($users as $id => $user) {
            $round = $id + 2;
            if (!empty($user['email']) && !is_valid_email($user['email'])) $messages[] = sprintf("ایمیل در کاربر ردیف %s مشکل دارد!", $round);
            if (!empty($user['mobile']) && !is_valid_mobile($user['mobile'])) $messages[] = sprintf("موبایل در کاربر ردیف %s مشکل دارد!", $round);
            if (!empty($user['national_code']) && !is_valid_national_code($user['national_code'])) $messages[] = sprintf("کد ملی در کاربر ردیف %s مشکل دارد!", $round);
            if (!empty($user['gender']) && !in_array($user['gender'], ['m', 'f', 'n'])) $messages[] = sprintf("جنیست در کاربر ردیف %s مشکل دارد!", $round);
        }
        if (!empty($messages)) {
            $this->setError($messages);
            return true;
        }
        return false;
    }

    /**
     * @throws UnavailableStream
     * @throws Exception
     */
    public function getUploadedUsers(): array
    {
        $file = $this->requestData['file'];
        $csv = Reader::createFromPath($file->getRealPath());
        $csv->setHeaderOffset(0);
        $records = $csv->getRecords();
        foreach ($records as $user) $users[] = $this->getNewUserData($user);
        return $users;
    }

    private function getNewUserData(array $user): array
    {
        return [
            'real_name' => empty($user['name']) ? null : $user['name'],
            'display_name' => empty($user['name']) ? null : $user['name'],
            'mobile' => empty($user['mobile']) ? null : $user['mobile'],
            'email' => empty($user['email']) ? null : $user['email'],
            'username' => empty($user['national_code']) ? (empty($user['mobile']) ? null : $user['mobile']) : $user['national_code'],
            'national_code' => empty($user['national_code']) ? null : $user['national_code'],
            'gender' => empty($user['gender']) ? null : $user['gender'],
            'birth_date' => empty($user['birth_date']) ? null : DateTime::jalaliToGregorian($user['birth_date']),
            'created_at' => now(),
            'updated_at' => now(),
            'city' => array_search(trim($user['city'] ?? '', ' '), $this->cities) ?: null,
        ];
    }
}
