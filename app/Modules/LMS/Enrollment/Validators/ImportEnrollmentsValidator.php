<?php

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;
use App\Core\General\Utilities\DateTime;
use App\Core\General\Utilities\Lang;
use App\Core\Location\Entities\City;
use App\Core\User\Entities\User;
use App\Modules\LMS\Product\Entities\Product;
use JetBrains\PhpStorm\NoReturn;
use League\Csv\Exception;
use League\Csv\Reader;
use League\Csv\UnavailableStream;

class ImportEnrollmentsValidator extends EntityValidator
{
    public function rules(): array
    {
        return [
            'file' => 'required',
        ];
    }

    public function hasCustomError(): bool
    {
        $enrollments = $this->getUploadedEnrollments();
        foreach ($enrollments as $id => $enrollment) {
            $round = $id + 2;
            if (empty($enrollment['course_id']) && !is_numeric($enrollment['course_id'])) $messages[] = sprintf("فیلد course_id در ردیف %s ناقص است.", $round);
            if (empty($enrollment['price']) && !is_numeric($enrollment['price']) && $enrollment['price'] !== 0) $messages[] = sprintf("فیلد price در ردیف %s ناقص است.", $round);
            if (empty($enrollment['paid_at'])) $messages[] = sprintf("فیلد paid_at در ردیف %s ناقص است.", $round);
            if (empty($enrollment['email']) && empty($enrollment['mobile'])) $messages[] = sprintf("به حداقل یکی از ستون های ایمیل یا موبایل در ردیف %s نیاز است!", $round);
            if (!empty($enrollment['email']) && !is_valid_email($enrollment['email'])) $messages[] = sprintf("ایمیل در ردیف %s مشکل دارد!", $round);
            if (!empty($enrollment['mobile']) && !is_valid_mobile($enrollment['mobile'])) $messages[] = sprintf("موبایل در ردیف %s مشکل دارد!", $round);
            if (is_null($enrollment['user'])) $messages[] = sprintf("کاربر در ردیف %s یافت نشد!", $round);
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
    public function getUploadedEnrollments(): array
    {
        $file = $this->requestData['file'];
        $csv = Reader::createFromPath($file->getRealPath());
        $csv->setHeaderOffset(0);
        $records = $csv->getRecords();
        foreach ($records as $enrollment) $enrollments[] = $this->getNewUserData($enrollment);
        return $enrollments;
    }

    private function getNewUserData(array $enrollment): array
    {

        $enrollment = [
            'mobile' => empty($enrollment['mobile']) ? null : $enrollment['mobile'],
            'email' => empty($enrollment['email']) ? null : $enrollment['email'],
            'course_id' => empty($enrollment['course_id']) ? null : $enrollment['course_id'],
            'price' => empty($enrollment['price']) ? 0 : Lang::toEnglish($enrollment['price']),
            'paid_at' => empty($enrollment['paid_at']) ? null : DateTime::jalaliToGregorian($enrollment['paid_at']),
            'user' => null,
            'product' => null,
        ];

        if (!is_null($enrollment['course_id']))
            $enrollment['product'] = Product::find($enrollment['course_id']);
        if (!is_null($enrollment['email']))
            $enrollment['user'] = User::findByEmail($enrollment['email']) ?? null;
        if (!is_null($enrollment['mobile']))
            $enrollment['user'] = $enrollment['user'] ?? User::findByEmail($enrollment['mobile']) ?? null;
        return $enrollment;
    }
}
