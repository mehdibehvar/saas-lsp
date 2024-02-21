<?php

namespace App\Modules\LMS\Enrollment\Services;

use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Product\Entities\Product;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;
use App\Modules\HLMS\Entities\Course as HlmsCourse;

class ImportEnrollmentService
{
    private Collection $users;
    private Collection $products;
    private Collection $enrollments;
    private Collection $pureEnrollments;
    private \Iterator $records;
    private EnrollmentType $enrollmentType;

    /**
     * @throws UnavailableStream
     * @throws Exception
     */
    public static function make(array $data): self
    {
        $importEnrollments = new self();
        $importEnrollments->records = $importEnrollments->getFileRecords($data['file']);
        $importEnrollments->pureEnrollments = $importEnrollments->preparePureEnrollments($importEnrollments->records);
        $importEnrollments->enrollmentType = empty($data['type']) ? EnrollmentType::Product : EnrollmentType::tryFrom($data['type']);
        $importEnrollments->users = $importEnrollments->fetchAllUsers();
        $importEnrollments->products = $importEnrollments->fetchAllProducts();
        $importEnrollments->enrollments = $importEnrollments->getEnrollmentsData();
        return $importEnrollments;
    }

    public function getCreationData(): array
    {
        $creationData = [];
        $enrollments = $this->enrollments;
        foreach ($enrollments as $enrollment) {
            $creationData[] = [
                'entity' => $enrollment['entity'],
                'user' => $enrollment['user'],
                'type' => $this->enrollmentType,
                'price' => $enrollment['price'],
                'isFree' => false,
                'paidAt' => Carbon::parse($enrollment['paid_at'])
            ];
        }
        return $creationData;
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

    public function getEnrollmentsData(): Collection
    {
        $pureEnrollments = $this->pureEnrollments;
        foreach ($pureEnrollments as $enrollment) {
            $enrollment['user'] = $this->getUser($enrollment['email'], $enrollment['mobile']) ?? $enrollment['email'] ?? $enrollment['mobile'];
            $enrollment['entity'] = $this->getEntity($enrollment['course_id']);
            $enrollments[] = $enrollment;
        }
        return collect($enrollments ?? []);
    }

    private function preparePureEnrollments(array|\Iterator $records): Collection
    {
        $pureEnrollments = [];
        foreach ($records as $record)
            $pureEnrollments[] = [
                'mobile' => empty($record['mobile']) ? null : (strlen($record['mobile']) === 10 ? '0'.$record['mobile'] : $record['mobile']),
                'email' => empty($record['email']) ? null : $record['email'],
                'course_id' => empty($record['course_id']) ? null : $record['course_id'],
                'price' => empty($record['price']) ? 0 : Lang::toEnglish($record['price']),
                'paid_at' => empty($record['paid_at']) ? null : Carbon::parse(DateTime::jalaliToGregorian($record['paid_at'])),
            ];
        return collect($pureEnrollments);
    }

    private function getUser(string|null $email, string|null $mobile)
    {
        return $this->users->where('mobile', $mobile)->first() ?? $this->users->where('email', $email)->first() ?? null;
    }

    private function getEntity(int $course_id)
    {
        return $this->products->where('id', $course_id)->first() ?? null;
    }

    private function fetchAllUsers(): Collection
    {
        $emails = $this->pureEnrollments->pluck('email')->toArray();
        $mobiles = $this->pureEnrollments->pluck('mobile')->toArray();
        return User::whereIn('email', $emails)->orWhereIn('mobile', $mobiles)->get();
    }

    private function fetchAllProducts(): Collection
    {
        $courseIds = $this->pureEnrollments->pluck('course_id')->toArray();
        if ($this->enrollmentType == EnrollmentType::Product)
            $products = Product::findMany($courseIds);
        if ($this->enrollmentType == EnrollmentType::HlmsCourse)
            $products = HlmsCourse::findMany($courseIds);
        return $products ?? collect([]);
    }
}
