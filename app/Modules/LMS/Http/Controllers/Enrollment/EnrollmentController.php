<?php

namespace Modules\LMS\Http\Controllers\Enrollment;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\WebResponse;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Modules\LMS\Entities\Enrollment\ChapterEnrollment;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Http\Filters\EnrollmentFilter;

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

        return WebResponse::appView('module.lms.enrollment.list', compact('enrollments', 'products', 'onSaleProducts'));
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
}
