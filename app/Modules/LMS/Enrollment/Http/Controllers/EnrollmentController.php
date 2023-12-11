<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Contracts\Exceptions\ValidateException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Services\EnrollmentService;
use App\Modules\LMS\Enrollment\Services\ImportEnrollmentService;
use App\Modules\LMS\Enrollment\Entities\Certification;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Enrollment\Exceptions\Business\EnrollmentApplicationException;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Enrollment\Validators\AddCertificationValidator;
use App\Modules\LMS\Enrollment\Validators\EnrollFreelyValidator;
use App\Modules\LMS\Enrollment\Validators\EnrollGiftsValidator;
use App\Modules\LMS\Enrollment\Validators\ImportEnrollmentsValidator;
use App\Modules\LMS\Enrollment\Validators\TransferEnrollmentValidator;
use App\Modules\LMS\Enrollment\Validators\UpdateActivationEnrollmentValidator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\LMS\Product\Services\UserProductService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use League\Csv\Exception;
use League\Csv\UnavailableStream;

class EnrollmentController extends Controller
{
    private UserProductService $userProductService;

    public function __construct()
    {
        $this->userProductService = new UserProductService();
    }

    public function index(Request $request)
    {
        $enrollmentFilter = new EnrollmentFilter();
        $enrollments = $enrollmentFilter
            ->with([
                'user.enrollments.entity',
                'entity',
            ])
            ->search($request->get('s'))
            ->product($request->get('product'))
//            ->type($request->get('type'))
            ->where('entity_type', '=', 'lms_products')
            ->orderByDesc('id')
            ->paginate(config('pagination.default_per_page'), ['*'], 'page', $request->get('page'));

        $products = Product::query()->select(['id', 'title'])->get()->map(function ($item) {
            return ['id' => $item->id, 'name' => $item->title];
        })->values()->toArray();

        $enrollmentTypes = EnrollmentType::persianList();

        return WebResponse::view('modules.lms.enrollment.list', compact('enrollments', 'products', 'enrollmentTypes'));
    }

    public function updateActivation(Request $request, Enrollment $enrollment)
    {
        $updateActivationEnrollmentValidator = UpdateActivationEnrollmentValidator::validateOrFail($request->all());

        if ($updateActivationEnrollmentValidator->get('is_active')) {
            $enrollment->activate()->save();
        } else {
            $enrollment->deactivate($updateActivationEnrollmentValidator->get('inactivation_description'))->save();
        }

        return JsonResponse::success('بروزرسانی انجام شد');
    }

    public function transferEnrollment(Request $request, Enrollment $enrollment)
    {
        $transferEnrollmentValidator = TransferEnrollmentValidator::validateOrFail($request->all());
        if (!is_null($enrollment->refunded_at)) {
            return JsonResponse::forbidden('دانشجو از این دوره انصراف داده است.');
        }

        $newUser = User::findByEmail($transferEnrollmentValidator->get('email'));
        if ($this->userProductService->getEnrollment($enrollment->entity, $newUser)) {
            return JsonResponse::forbidden(sprintf("%s قبلا در دوره %s ثبت نام شده است.", $newUser->real_name, $enrollment->entity->title));
        }

        $updatedEnrollment = Enrollment::where('id', $enrollment->id)->update(['user_id' => $newUser->id]);
        //TODO: Invoice
//        $updatedInvoice = Invoice::where('enrollment_id', $enrollment->id)->update(['user_id' => $newUser->id]);

        return JsonResponse::success(sprintf("به %s انتقال یافت", $newUser->real_name));
    }

    public function mine(Request $request)
    {
        $user = UserService::user();
        $enrollments = Enrollment::with('entity', 'invoices')
            ->where('user_id', $user->id)
            ->where('refunded_at', null)
            ->get();

        $chapterEnrollments = ChapterEnrollment::where('user_id', $user->id)->get();

        $groupedChapters = [];
        foreach ($chapterEnrollments as $chapterEnrollment) {
            $groupedChapters[$chapterEnrollment->category_id][] = $chapterEnrollment;
        }

        return WebResponse::view('app.profile.my-enrollments.mine', compact('enrollments', 'chapterEnrollments', 'groupedChapters', 'user'));
    }

    public function enrollFreely(Request $request)
    {
        $enrollFreelyValidator = EnrollFreelyValidator::validateOrFail($request->all());

        $user = User::find($enrollFreelyValidator->get('user_id'));

        $description = "ثبت نام توسط " . UserService::user()->display_name . "<br>" . $enrollFreelyValidator->get('description');
        $enrollmentService = new EnrollmentService($enrollFreelyValidator->getEntity(), $user, $enrollFreelyValidator->enrollmentType);
        $enrollmentService->setPayAmount($enrollFreelyValidator->get('pay_amount', 0));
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
        $targetProduct = Product::find($enrollGiftsValidator->get('target_product_id'));

        $enrollments = Enrollment::query()
            ->where('entity_id', $enrollGiftsValidator->get('src_product_id'))
            ->where('entity_type', 'lms_products')
            ->whereNull('refunded_at')
            ->get();

        $giftedCount = 0;
        foreach ($enrollments as $enrollment) {
            if ($this->userProductService->getEnrollment($targetProduct, User::find($enrollment->user_id))) {
                continue;
            }

            $gift = Enrollment::gift($targetProduct, $enrollment->user, $enrollment);
            $gift->save();

            event(new EnrollmentRegistered(
                Enrollment::find($gift->id),
                $enrollment->user,
                $request->ip()
            ));

            $giftedCount++;
        }


        return JsonResponse::success(sprintf("دوره %s به %s نفر اهدا شد", $targetProduct->title, Lang::toPersian($giftedCount)));
    }

    public function enrollChapterFreely($userId, $chapterIds)
    {
        $enrolledChapterCount = 0;
        $user = User::find($userId);
        foreach ($chapterIds as $chapterId) {
            $chapter = ProductItem::find($chapterId);
            if (is_null($chapter) or $this->userProductService->getEnrollment($chapter, $user)) {
                continue;
            }

            $enrollmentService = new EnrollmentService($chapter, $user, EnrollmentType::Chapter);
            $enrollmentService->save();

            $enrolledChapterCount++;
        }

        return JsonResponse::success(sprintf("%s ثبت نام در سرفصل انجام شد", $enrolledChapterCount));
    }

    public function addCertificate(Request $request)
    {
        $addCertificationValidator = AddCertificationValidator::validateOrFail($request->all());

        $hash = Str::random(10);
        $courseName = Product::find($addCertificationValidator->get('product_id')[0])->title;

        Certification::create([
            'user_id' => $addCertificationValidator->get('user_id'),
            'username' => $addCertificationValidator->get('fullname'),
            'course_name' => $courseName,
            'grade' => $grade ?? 'B',
            'hash' => $hash,
            'exported_at' => $addCertificationValidator->get('exported_at'),
            'description' => ''
        ]);

        $link = "https://7Learn.com/crt?h=$hash";

        $user = User::find($addCertificationValidator->get('user_id'));

        return JsonResponse::success(sprintf("آدرس گواهی صادر شده: %s", $link));
    }

    public function emergencyRefund(Request $request, Enrollment $enrollment)
    {
        try {
            if (!is_null($enrollment->refunded_at)) {
                throw EnrollmentApplicationException::enrollmentIsAlreadyRefunded();
            }

            $enrollment->refund(Carbon::now())->save();
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('انصراف ثبت شد');
    }

    public function importFrom()
    {
        return WebResponse::view('modules.lms.enrollment.import-form');
    }

    /**
     * @throws UnavailableStream
     * @throws Exception
     * @throws ValidateException
     */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv']);
        $enrollmentService = ImportEnrollmentService::make($request->all());
        ImportEnrollmentsValidator::validateOrFail([
            'enrollments' => $enrollmentService->getEnrollmentsData()
        ]);
        $enrollments = $enrollmentService->getCreationData();
        foreach ($enrollments as $enr)
            try {
                $newEnrollments[] = (new EnrollmentService($enr['entity'], $enr['user'], $enr['type']))
                ->setPayAmount($enr['price'])
                ->setForceFree($enr['isFree'])
                ->setCreatedAt($enr['paidAt'])
                ->save();

            } catch (EnrollmentApplicationException $e) {
                $errors[] = sprintf('کاربر %s پیش از این در دوره %s ثبت نام شده است.', $enr['user']->real_name, $enr['entity']->title ?? $enr['entity']->name_fa);
            }
        !isset($errors) ?: throw new ValidateException($errors);
        return WebResponse::view('modules.lms.enrollment.import-form', ['newEnrollments' => $newEnrollments ?? []]);
    }

    public function toggleActive(Request $request, Enrollment $enrollment)
    {
        $enrollment->toggleActive()->save();

        return JsonResponse::success('ذخیره شد');
    }
}
