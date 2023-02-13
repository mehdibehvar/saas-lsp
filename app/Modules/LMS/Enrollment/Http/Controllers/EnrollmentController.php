<?php

namespace App\Modules\LMS\Enrollment\Http\Controllers;

use App\Core\General\Contracts\Exceptions\BusinessException;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\ChapterEnrollment;
use App\Modules\LMS\Enrollment\Enums\EnrollmentType;
use App\Modules\LMS\Enrollment\Http\Filters\EnrollmentFilter;
use App\Modules\LMS\Entities\Enrollment\Enrollment;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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
        $enrollmentTypes = EnrollmentType::persianList();

        return WebResponse::appView('module.lms.enrollment.list', compact('enrollments', 'products', 'onSaleProducts', 'enrollmentTypes'));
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

        return WebResponse::appView('app.profile.my-enrollments.mine', compact('enrollments', 'chapterEnrollments', 'groupedChapters', 'user'));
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
}
