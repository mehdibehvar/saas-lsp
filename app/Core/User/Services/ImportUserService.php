<?php

namespace App\Core\User\Services;

use App\Core\General\Utilities\DateTime;
use App\Core\Location\Entities\City;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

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
        $importUserService = new self();
        $importUserService->cities = City::all();
        $importUserService->records = $importUserService->getFileRecords($data['file']);
        $importUserService->users = $importUserService->createUserStructure($importUserService->records);
        return $importUserService;
    }

    /**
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
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    private function createUserStructure(\Iterator $records): array
    {
        $users = [];
        foreach ($records as $record) {
            $mobile = empty($record['mobile']) ? null : '0' . ltrim($record['mobile'], '0');
            $newUser = [
                'real_name' => empty($record['name']) ? null : $record['name'],
                'display_name' => empty($record['name']) ? null : $record['name'],
                'mobile' => $mobile,
                'email' => empty($record['email']) ? null : $record['email'],
                'username' => empty($record['username']) ? (empty($mobile) ? null : $mobile) : $record['username'],
                'national_code' => $this->getNationalCode($record['national_code']),
                'gender' => empty($record['gender']) ? null : str_replace(['مرد', 'زن'], ['m', 'f'], $record['gender']),
                'birth_date' => empty($record['birth_date']) ? null : DateTime::jalaliToGregorian($record['birth_date']),
                'created_at' => now(),
                'updated_at' => now(),
                'city' => $this->getCity($record['city'])?->id ?? null,
            ];
            $meta = null;
            if (request()->has('email_status') and request()->get('email_status') == 'verified') $meta['email_verified'] = true;
            if (request()->has('mobile_status') and request()->get('mobile_status') == 'verified') $meta['mobile_verified'] = true;
            $newUser['meta'] = $meta;
            $users[] = $newUser;
        }
        return $users;
    }

    private function getCity(string $param): ?City
    {
        return $this->cities->where('name', '%LIKE%', $param)->first();
    }

    private function getNationalCode(string $nationalCode): null|string
    {
        $nationalCode = empty($nationalCode) ? null : $nationalCode;
        if (strlen($nationalCode) < 10 and !is_null($nationalCode))
            do
                $nationalCode = '0' . $nationalCode;
            while (strlen($nationalCode) < 10);
        return $nationalCode;
    }
}
