<?php

declare(strict_types=1);

namespace App\Modules\LMS\Enrollment\Validators;

use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class ImportEnrollmentsValidator extends EntityValidator
{
    private array $messages = [];

    public function hasCustomError(): bool
    {
        $enrollments = $this->requestData;

        if ($this->hasInvalidHeader($enrollments)) {
            return true;
        }

        $this->validateEnrollments($enrollments);

        if (! empty($this->messages)) {
            $this->setError(implode('<br>', $this->messages));

            return true;
        }

        return false;
    }

    private function hasInvalidHeader(array $enrollments): bool
    {
        return count($enrollments) > 0 && ! $this->validateHeader(array_values($enrollments)[0]);
    }

    private function validateEnrollments(array $enrollments): void
    {
        foreach ($enrollments as $id => $enrollment) {
            $this->validateEnrollment($enrollment, $id + 2);
        }
    }

    private function validateHeader(array $array): bool
    {
        $requiredKeys = ['course_id', 'price', 'paid_at'];

        foreach ($requiredKeys as $key) {
            if (! array_key_exists($key, $array)) {
                return false;
            }
        }

        return true;
    }

    private function validateEnrollment(array $enrollment, int $row): void
    {
        $this->validateCourseId($enrollment, $row);
        $this->validatePrice($enrollment, $row);
        $this->validatePaidAt($enrollment, $row);
        $this->validateEmailOrMobile($enrollment, $row);
        $this->validateEmail($enrollment, $row);
        $this->validateMobile($enrollment, $row);
    }

    private function validateCourseId(array $enrollment, int $row): void
    {
        if (empty($enrollment['course_id']) || ! is_numeric($enrollment['course_id'])) {
            $this->messages[] = sprintf('فیلد course_id در ردیف %s نامعتبر است.', $row);
        } elseif (! Rule::exists('lms_products')->where('id', $enrollment['course_id'])->exists()) {
            $this->messages[] = sprintf('محصولی با این course_id در ردیف %s در محصولات آموزشی وجود ندارد.', $row);
        }
    }

    private function validatePrice(array $enrollment, int $row): void
    {
        if (empty($enrollment['price']) && ! is_numeric($enrollment['price']) && $enrollment['price'] !== 0) {
            $this->messages[] = sprintf('فیلد price در ردیف %s نامعتبر است.', $row);
        }
    }

    private function validatePaidAt(array $enrollment, int $row): void
    {
        if (empty($enrollment['paid_at'])) {
            $this->messages[] = sprintf('فیلد paid_at در ردیف %s نامعتبر است.', $row);
        }
    }

    private function validateEmailOrMobile(array $enrollment, int $row): void
    {
        if (empty($enrollment['email']) && empty($enrollment['mobile'])) {
            $this->messages[] = sprintf('به حداقل یکی از ستون های ایمیل یا موبایل در ردیف %s نیاز است!', $row);
        }
    }

    private function validateEmail(array $enrollment, int $row): void
    {
        if (! empty($enrollment['email']) && ! is_valid_email($enrollment['email'])) {
            $this->messages[] = sprintf('ایمیل در ردیف %s نامعتبر است!', $row);
        }
    }

    private function validateMobile(array $enrollment, int $row): void
    {
        if (! empty($enrollment['mobile']) && ! is_valid_mobile($enrollment['mobile'])) {
            $this->messages[] = sprintf('موبایل در ردیف %s نامعتبر است!', $row);
        }
    }
}
