<?php

namespace Modules\LMS\Http\Controllers\API\V1;

use App\Core\User\Facades\UserService;
use App\Services\ResponseFactory\JsonResponse;
use App\Utilities\Lang;
use Core\Mentor\Entities\Mentor;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Modules\LMS\Entities\Enrollment\Enrollment;
use Modules\LMS\Entities\Product\Product;
use Modules\LMS\Http\Filters\ChaptersFilter;

class ProductController extends Controller
{
    public function list(Request $request)
    {
        $user = UserService::user();

        if ($user->can(['use_crm', 'publish_posts'])) {
            $products = Product::courses()->get(['id', 'title as name', 'title as text']);

        } elseif ($user->is(['teacher', 'mentor'])) {
            $mentorProductIDs = Mentor::where('user_id', $user->id)->pluck('product_id')->toArray();
            $teacherProductIDs = Product::whereJsonContains('teachers', [$user->id])->pluck('id')->toArray();
            $products = Product::whereIn('id', array_merge($mentorProductIDs, $teacherProductIDs))->get(['id', 'title as name', 'title as text']);

        } elseif ($user->isTeamMember()) {
            $products = Product::courses()->get(['id', 'title as name', 'title as text']);

        } else {
            $productIDs = Enrollment::query()
                ->where('user_id', $user->id)
                ->pluck('product_id')
                ->toArray();

            $products = Product::query()
                ->whereIn('id', $productIDs)
                ->get(['id', 'title as name', 'title as text']);

        }

        return JsonResponse::success($products);
    }

    public function chapters(Request $request)
    {
        $chaptersFilter = new ChaptersFilter();
        $chapters = $chaptersFilter->search($request->get('s'))->get();

        return JsonResponse::success('', $chapters);
    }

    public function onlineOldCourses(Request $request)
    {
        $keyword = $request->get('query') ?? '!!!';
        $courses = DB::table('lo7l_sl_courses')
            ->where('title', 'like', "%$keyword%")
            ->get(['id', 'title'])
            ->toArray();

        return JsonResponse::success('', $courses);
    }

    public function plans(Request $request)
    {
        $user = UserService::user();
        if (!$user->isTeamMember()) {
            return JsonResponse::forbidden('شما به این بخش دسترسی ندارید');
        }

        $keyword = $request->get('query') ?? '!!!';

        $plans = PaymentPlan::where('is_global', 0)->get();
        $result = [];
        foreach ($plans as $plan) {
            $type = ($plan->installment_count > 1) ? "اقساطی (" . Lang::toPersian($plan->installment_count) . " قسط)" : 'نقدی';
            $title = "$type: {$plan->product->title_short} " . Lang::toPersianPrice($plan->finalPrice);
            if (str_contains($title, $keyword))
                $result[] = ['id' => $plan->id, 'name' => $title, 'text' => $title];
        }

        return JsonResponse::success('', $result);
    }
}
