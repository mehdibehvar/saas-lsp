<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\General\Utilities\Lang;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Certification;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\Enrollment\Enums\SubscriptionType;
use App\Modules\LMS\Enrollment\Events\EnrollmentRegistered;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Enrollment\Validators\AddCertificationValidator;
use App\Modules\LMS\Enrollment\Validators\EnrollChapterFreelyValidator;
use App\Modules\LMS\Enrollment\Validators\EnrollFreelyValidator;
use App\Modules\LMS\Enrollment\Validators\EnrollGiftsValidator;
use App\Modules\LMS\Enrollment\Validators\TransferEnrollmentValidator;
use App\Modules\LMS\Enrollment\Validators\UpdateActivationEnrollmentValidator;
use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Entities\ProductItem;
use App\Modules\SalesFlow\Cart\Events\AddedItemToCart;
use App\Modules\SalesFlow\Cart\Events\CartCreated;
use App\Modules\SalesFlow\Cart\Http\Controllers\CartController;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $minProgress = intval($request->get('min_progress', 0)) / 100.0;

        $enrollmentFilter = new EnrollmentFilter();
        $enrollments = $enrollmentFilter->initEnrollmentQuery($minProgress)
            ->search($request->get('s'))
            ->product($request->get('product'))
            ->type($request->get('type'))
            ->paginate(config('pagination.default_per_page'), ['*'], 'page', $request->get('page'));

        $products = Product::query()->select(['id', 'title'])->get()->map(function ($item) {
            return ['id' => $item->id, 'name' => $item->title];
        })->values()->toArray();

        $onSaleProducts = Product::getOnSaleProducts();
        $enrollmentTypes = SubscriptionType::persianList();
        $users = User::all();
        $chapters = [];
        foreach ($onSaleProducts as $product) {
            $chapters[$product->id] = $product->chapters;
        }

        return WebResponse::view('modules.lms.enrollment.list', compact('enrollments', 'products', 'onSaleProducts', 'enrollmentTypes', 'users', 'chapters'));
    }

    public function updateActivation(Request $request, Enrollment $subscription)
    {
        $updateActivationEnrollmentValidator = UpdateActivationEnrollmentValidator::validateOrFail($request->all());

        if ($updateActivationEnrollmentValidator->get('is_active')) {
            $subscription->activate()->save();
        } else {
            $subscription->deactivate($updateActivationEnrollmentValidator->get('inactivation_description'))->save();
        }

        return JsonResponse::success('بروزرسانی انجام شد');
    }

    public function transferEnrollment(Request $request, Enrollment $subscription)
    {
        $transferEnrollmentValidator = TransferEnrollmentValidator::validateOrFail($request->all());
        if (!is_null($subscription->refunded_at)) {
            return JsonResponse::forbidden('دانشجو از این دوره انصراف داده است.');
        }

        $newUser = User::findByEmail($transferEnrollmentValidator->get('email'));
        if (Enrollment::exists($newUser->id, $subscription->product_id)) {
            return JsonResponse::forbidden(sprintf("%s قبلا در دوره %s ثبت نام شده است.", $newUser->real_name, $subscription->product->title));
        }

        $updatedEnrollment = Enrollment::where('id', $subscription->id)->update(['user_id' => $newUser->id]);
        $updatedInvoice = Invoice::where('enrollment_id', $subscription->id)->update(['user_id' => $newUser->id]);

        return JsonResponse::success(sprintf("به %s انتقال یافت", $newUser->real_name));
    }

    public function mine(Request $request)
    {
        $user = UserService::user();
        $enrollments = Enrollment::with('product', 'invoices')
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

    public function subscribeFreely(Request $request, Product $product)
    {
        $user = UserService::user();
        try {
            $enrollment = Enrollment::free($product, $user);
            $enrollment->save();
        } catch (BusinessException $exception) {

        }

        return WebResponse::view('front.payment.subscribe', compact('product', 'enrollment'));
    }

    public function demoEnrollment(Request $request)
    {
        $product = Product::notDraft()->find($request->get('product_id'));
        $user = UserService::user();

        try {
            $enrollment = Enrollment::demo($product, $user);
            $enrollment->save();
        } catch (BusinessException $exception) {

        }

        return WebResponse::view('front.payment.subscribe', compact('product', 'enrollment'));
    }

    public function enrollFreely(Request $request)
    {
        $enrollFreelyValidator = EnrollFreelyValidator::validateOrFail($request->all());

        $product = Product::find($enrollFreelyValidator->get('product_id')[0]);
        $user = User::find($enrollFreelyValidator->get('user_id')[0]);

        $subscription = Enrollment::direct($product, $user, $enrollFreelyValidator->get('pay_amount'));
        $subscription->description = "ثبت نام توسط " . UserService::user()->display_name . "<br>" . $enrollFreelyValidator->get('description');
        $subscription->save();

        event(new EnrollmentRegistered(
            Enrollment::find($subscription->id),
            $request->ip()
        ));

        return JsonResponse::success('با موفقیت انجام شد');
    }

    public function gift(Request $request)
    {

        $enrollGiftsValidator = EnrollGiftsValidator::validateOrFail($request->all());
        $targetProduct = Product::find($enrollGiftsValidator->get('target_product_id'));

        $enrollments = Enrollment::where('entity_id', $enrollGiftsValidator->get('src_product_id'))->where('entity_type', Product::class)->whereNull('refunded_at')->get();

        $giftedCount = 0;
        foreach ($enrollments as $enrollment) {
            if (Enrollment::exists($enrollment->user_id, $targetProduct->id)) {
                continue;
            }

            $gift = Enrollment::gift($targetProduct, $enrollment->user, $enrollment);
            $gift->save();

            event(new EnrollmentRegistered(
                Enrollment::find($gift->id),
                $request->ip()
            ));

            $giftedCount++;
        }


        return JsonResponse::success(sprintf("دوره %s به %s نفر اهدا شد", $targetProduct->title, Lang::toPersian($giftedCount)));
    }

    public function enrollChapterFreely(Request $request)
    {
        $enrollChapterFreelyValidator = EnrollChapterFreelyValidator::validateOrFail($request->all());
        $chapterIds = $enrollChapterFreelyValidator->get('chapter_ids');
        $userId = $enrollChapterFreelyValidator->get('user_id')[0];

        $enrolledChapterCount = 0;
        foreach ($chapterIds as $chapterId) {
            $chapter = ProductItem::find($chapterId);
            if (is_null($chapter) or ChapterEnrollment::exists($userId, $chapterId)) {
                continue;
            }

            $chapterEnrollment = ChapterEnrollment::free($userId, $chapterId);
            $chapterEnrollment->save();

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
            'user_id' => $addCertificationValidator->get('user_id')[0],
            'username' => $addCertificationValidator->get('fullname'),
            'course_name' => $courseName,
            'grade' => $grade ?? 'B',
            'hash' => $hash,
            'exported_at' => $addCertificationValidator->get('exported_at'),
            'description' => ''
        ]);

        $link = "https://7Learn.com/crt?h=$hash";

        $user = User::find($addCertificationValidator->get('user_id')[0]);

        return JsonResponse::success(sprintf("آدرس گواهی صادر شده: %s", $link));
    }
}
