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
    public function hasCustomError(): bool
    {
        $enrollments = $this->requestData['enrollments'];
        foreach ($enrollments as $id => $enrollment) {
            $round = $id + 2;
            if (empty($enrollment['course_id']) && !is_numeric($enrollment['course_id'])) $messages[] = sprintf("فیلد course_id در ردیف %s ناقص است.", $round);
            if (empty($enrollment['price']) && !is_numeric($enrollment['price']) && $enrollment['price'] !== 0) $messages[] = sprintf("فیلد price در ردیف %s ناقص است.", $round);
            if (empty($enrollment['paid_at'])) $messages[] = sprintf("فیلد paid_at در ردیف %s ناقص است.", $round);
            if (empty($enrollment['email']) && empty($enrollment['mobile'])) $messages[] = sprintf("به حداقل یکی از ستون های ایمیل یا موبایل در ردیف %s نیاز است!", $round);
            if (!empty($enrollment['email']) && !is_valid_email($enrollment['email'])) $messages[] = sprintf("ایمیل در ردیف %s مشکل دارد!", $round);
            if (!empty($enrollment['mobile']) && !is_valid_mobile($enrollment['mobile'])) $messages[] = sprintf("موبایل در ردیف %s مشکل دارد!", $round);
            if (is_null($enrollment['user'])) $messages[] = sprintf("اطلاعات کاربر در ردیف %s معتبر نیست!", $round);
            if (is_null($enrollment['entity'])) $messages[] = sprintf("آیدی دوره در ردیف %s معتبر نیست!", $round);
        }
        if (!empty($messages)) {
            $this->setError($messages);
            return true;
        }
        return false;
    }
}
