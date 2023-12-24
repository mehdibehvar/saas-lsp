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

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Jobs\GiftEnrollmentJob;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Enrollment\Validators\EnrollFreelyValidator;
use App\Modules\LMS\Enrollment\Validators\EnrollGiftsValidator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class FreeEnrollmentController extends Controller
{
    public function __construct(
        private UserProductService $userProductService
    ) {
    }

    public function enrollFreely(Request $request)
    {
        $validator = EnrollFreelyValidator::validateOrFail($request->all());

        $user = User::find($validator->get('user_id'));

        $description       = 'ثبت نام توسط ' . UserService::user()->display_name . '<br>' . $validator->get('description');
        $enrollmentService = new EnrollmentService($validator->getEntity(), $user, $validator->enrollmentType);
        $enrollmentService->setPayAmount((int) $validator->get('pay_amount', 0));
        $enrollmentService->setDescription($description);
        $enrollment = $enrollmentService->save();

        event(new EnrollmentRegistered(
            Enrollment::find($enrollment->id),
            $user,
            $request->ip()
        ));

        return JsonResponse::success('با موفقیت انجام شد');
    }

    public function gift(Request $request)
    {
        $enrollGiftsValidator = EnrollGiftsValidator::validateOrFail($request->all());
        $targetProduct        = Product::find($enrollGiftsValidator->get('target_product_id'));
        $sourceProduct        = Product::find($enrollGiftsValidator->get('src_product_id'));
        $studentsCountForGift = Enrollment::query()
            ->where('entity_id', $sourceProduct->id)
            ->where('entity_type', 'lms_products')
            ->whereNull('refunded_at')
            ->count()
        ;

        GiftEnrollmentJob::dispatch($sourceProduct, $targetProduct);

        return JsonResponse::success(sprintf('در حال اهدا کردن محصول %s به %s دانشجو', $targetProduct->title, Lang::toPersian($studentsCountForGift)));
    }

    public function enrollChapterFreely($userId, $chapterIds)
    {
        $enrolledChapterCount = 0;
        $user                 = User::find($userId);
        foreach ($chapterIds as $chapterId) {
            $chapter = ProductItem::find($chapterId);
            if (null === $chapter || $this->userProductService->getEnrollment($chapter, $user)) {
                continue;
            }

            $enrollmentService = new EnrollmentService($chapter, $user, EnrollmentType::Chapter);
            $enrollmentService->save();

            ++$enrolledChapterCount;
        }

        return JsonResponse::success(sprintf('%s ثبت نام در سرفصل انجام شد', $enrolledChapterCount));
    }

    public function emergencyRefund(Request $request, Enrollment $enrollment)
    {
        try {
            if (null !== $enrollment->refunded_at) {
                throw EnrollmentApplicationException::enrollmentIsAlreadyRefunded();
            }

            $enrollment->refund(Carbon::now())->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('انصراف ثبت شد');
    }
}
