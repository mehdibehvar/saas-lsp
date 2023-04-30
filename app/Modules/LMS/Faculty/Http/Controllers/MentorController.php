<?php

namespace App\Modules\LMS\Faculty\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\LMS\Faculty\Entities\Faculty;
use App\Modules\LMS\Faculty\Enums\Level;
use App\Modules\LMS\Faculty\Http\Filters\MentorFilter;
use App\Modules\LMS\Faculty\Validators\Mentor\AssignMentorToAProductValidator;
use App\Modules\LMS\Faculty\Validators\Mentor\SetAssistantValidator;
use App\Modules\LMS\Faculty\Validators\Mentor\UpdateUserSlugValidator;
use App\Modules\LMS\Product\Entities\Product;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    public function index(Request $request)
    {
        $mentors = (new MentorFilter)
            ->search($request->get('s'))
            ->paginate(config('pagination.default_per_page'));

        $mentorsLevel = Level::cases();
        $users = User::all();
        $products = Product::all();

        return WebResponse::appView('modules.lms.mentor.list', compact('mentors', 'mentorsLevel', 'users', 'products'));
    }

    public function changeLevel(Request $request, Faculty $faculty)
    {
        $level = Level::from($request->get('level'));
        $faculty->changeLevel($level)->save();

        return JsonResponse::success("سطح منتور تغییر پیدا کرد.");
    }

    public function setAssistant(Request $request, Faculty $faculty)
    {
        $setAssistantValidator = SetAssistantValidator::validateOrFail($request->all());

        $faculty->setAssistant($setAssistantValidator->get('is_assistant'))->save();

        if ($setAssistantValidator->get('is_assistant')) {
            return JsonResponse::success('منتور به دستیار استاد تبدیل شد');
        }

        return JsonResponse::success('دستیاری منتور برداشته شد');
    }

    public function delete(Request $request, Faculty $faculty)
    {
        if (!$request->has('check')) {
            JsonResponse::unprocessableEntity('لطفا بله یا خیر یا انتخاب کنید');
        }

        if ($request->get('check') == '0') {
            return JsonResponse::success('');
        }

        $products = $faculty->products();

        foreach ($products as $product) {
            $product->removeMentor($faculty->id);
        }

        return JsonResponse::success('منتور حذف شد');
    }

    public function updateUserSlug(Request $request, Faculty $faculty)
    {
        $updateUserSlugValidator = UpdateUserSlugValidator::validateOrFail($request->all());

        $faculty->user()->update([
            'slug' => $updateUserSlugValidator->get('slug'),
        ]);

        return JsonResponse::success('اسلاگ بروزرسانی شد');
    }

    public function assignMentorToAProduct(Request $request)
    {
        $assignMentorToAProductValidator = AssignMentorToAProductValidator::validateOrFail($request->all());
        $user = User::find($assignMentorToAProductValidator->get('user_id')[0]);
        $product = Product::find($assignMentorToAProductValidator->get('product_id')[0]);

        Faculty::new($user, $product, Level::from($assignMentorToAProductValidator->get('level')[0]), $assignMentorToAProductValidator->get('is_assistant'));

        return JsonResponse::success('منتور به دوره اضافه شد');
    }
}
