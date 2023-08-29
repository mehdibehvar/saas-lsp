<?php

namespace App\Core\User\Services;

use App\Core\General\Utilities\DateTime;
use App\Core\Location\Entities\City;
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

    private function createUserStructure(\Iterator $records): array
    {
        $users = [];
        foreach ($records as $record) {
            $newUser = [
                'real_name' => empty($record['name']) ? null : $record['name'],
                'display_name' => empty($record['name']) ? null : $record['name'],
                'mobile' => empty($record['mobile']) ? null : '0' . ltrim($record['mobile'], '0'),
                'email' => empty($record['email']) ? null : $record['email'],
                'username' => empty($record['national_code']) ? (empty($record['mobile']) ? null : $record['mobile']) : $record['national_code'],
                'national_code' => empty($record['national_code']) ? null : $record['national_code'],
                'gender' => empty($record['gender']) ? null : str_replace(['مرد', 'زن'], ['m', 'f'], $record['gender']),
                'birth_date' => empty($record['birth_date']) ? null : DateTime::jalaliToGregorian($record['birth_date']),
                'created_at' => now(),
                'updated_at' => now(),
                'city' => $this->getCity($record['city'])?->id ?? null,
            ];
            $meta = null;
            if (!empty($record['personal_code'])) $meta['personal_code'] = $record['personal_code'];
            $newUser['meta'] = $meta;
            $users[] = $newUser;
        }
        return $users;
    }

    private function getCity(string $param): ?City
    {
        return $this->cities->where('name', '%LIKE%', $param)->first();
    }
}
