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

namespace App\Core\User\Services;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Utilities\CustomValidator;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\StringUtility;
use App\Core\Location\Entities\City;
use App\Core\User\Validators\ImportUsersValidator;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

class ImportUserService
{
    private Collection $cities;

    private \Iterator $records;

    private array $users;

    /**
     * @throws UnavailableStream
     * @throws Exception
     */
    public static function make(array $data): self
    {
        if (!isset($data['file']) || !$data['file']->isValid()) {
            throw new \InvalidArgumentException('Invalid file upload.');
        }

        $importUserService          = new self();
        $importUserService->cities  = City::all();
        $importUserService->records = $importUserService->getFileRecords($data['file']);
        $importUserService->users   = $importUserService->createUserStructure($importUserService->records);

        return $importUserService;
    }

    /**
     * @param mixed $file
     *
     * @throws UnavailableStream
     * @throws Exception
     */
    public function getFileRecords($file): \Iterator
    {
        $csv = Reader::createFromPath($file->getRealPath());
        $csv->setHeaderOffset(0);

        return $csv->getRecords();
    }

    public function getUsers(): array
    {
        return $this->users;
    }

    /**
     * @throws ValidateException
     */
    private function createUserStructure(\Iterator $records): array
    {
        $users = [];
        ImportUsersValidator::validateOrFail(collect($records)->toArray());

        foreach ($records as $index => $record) {
            $newUser         = $this->createNewUser($record);
            $newUser['meta'] = $this->getMeta();

            $users[] = $newUser;
        }

        return $users;
    }

    private function createNewUser(array $record): array
    {
        $mobile    = $this->getMobile($record);
        $birthDate = $this->getBirthDate($record);

        return [
            'real_name'     => $record['name'] ?? null,
            'display_name'  => $record['name'] ?? null,
            'mobile'        => $mobile,
            'email'         => empty($record['email']) ? null : $record['email'],
            'username'      => $record['username'] ?? ($mobile ?? null),
            'national_code' => empty($record['national_code']) ? null : $this->getNationalCode($record['national_code']),
            'gender'        => $this->getGender($record),
            'birth_date'    => $birthDate,
            'created_at'    => now(),
            'updated_at'    => now(),
            'city'          => $this->getCityId($record),
        ];
    }

    private function getMobile(array $record): ?string
    {
        return empty($record['mobile']) ? null : StringUtility::transformMobile($record['mobile']);
    }

    private function getBirthDate(array $record): ?Carbon
    {
        if (empty($record['birth_date']) || !CustomValidator::isJalaliDateValid($record['birth_date'])) {
            return null;
        }

        return Carbon::parse(DateTime::jalaliToGregorian($record['birth_date']));
    }

    private function getGender(array $record): ?string
    {
        return empty($record['gender']) ? null : str_replace(['مرد', 'زن'], ['m', 'f'], $record['gender']);
    }

    private function getCityId(array $record): ?int
    {
        return empty($record['city']) ? null : $this->getCity($record['city'])?->id;
    }

    private function getMeta(): ?array
    {
        $meta = [];

        if ($this->isEmailVerified()) {
            $meta['email_verified'] = true;
        }

        if ($this->isMobileVerified()) {
            $meta['mobile_verified'] = true;
        }

        return !empty($meta) ? $meta : null;
    }

    private function isEmailVerified(): bool
    {
        return request()->has('email_status') && 'verified' === request()->get('email_status');
    }

    private function isMobileVerified(): bool
    {
        return request()->has('mobile_status') && 'verified' === request()->get('mobile_status');
    }

    private function getCity(string $param): ?City
    {
        return $this->cities->where('name', 'LIKE', "%{$param}%")->first();
    }

    private function getNationalCode(string $nationalCode): ?string
    {
        $nationalCode = $this->validateNationalCode($nationalCode);

        return $this->padNationalCode($nationalCode);
    }

    private function validateNationalCode(string $nationalCode): ?string
    {
        return !is_valid_national_code($nationalCode) ? null : $nationalCode;
    }

    private function padNationalCode(?string $nationalCode): ?string
    {
        if (null === $nationalCode || \strlen($nationalCode) >= 10) {
            return $nationalCode;
        }

        return number_to_en(str_pad($nationalCode, 10, '0', STR_PAD_LEFT));
    }
}
