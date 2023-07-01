<?php

namespace App\Modules\HLMS\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Filters\UsersFilter;
use App\Modules\HLMS\Entities\Course;
use App\Modules\HLMS\Entities\Subscription;
use App\Modules\HLMS\Http\Filters\SubscriptionFilter;
use App\Modules\HLMS\Validators\SubscriptionValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SubscriptionController
{
    public function list(Request $request)
    {
        $subscriptions = (new SubscriptionFilter())
            ->search($request->get('s'))
            ->course($request->get('course'))
            ->latest()
            ->paginate($request->get('p') ?? config('pagination.default_per_page'));

        $users = User::getForSelect();
        $courses = Course::getForSelect();

        return WebResponse::view(
            'modules.hlms.subscription.list',
            compact('subscriptions', 'users', 'courses')
        );
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $subscriptionIds = Subscription::query()
            ->pluck('id')->toArray();
        $query = User::query()->whereIn('id', $subscriptionIds);
        $users = (new UsersFilter($query))
            ->search($searchKey)
            ->get(['id', 'email', 'display_name']);

        return JsonResponse::success('', ['data' => $users]);
    }

    public function createOrUpdate(Request $request, Subscription $subscription)
    {
        $validator = SubscriptionValidator::validateOrFail($request->all());
        $data = $validator->only([
            'created_by', 'user_id', 'course_id', 'expires_at',
            'pay_amount', 'payload', 'is_active',
        ]);

        $subscription->created_by = UserService::userId();
        $subscription->user_id = $data['user_id'];
        $subscription->course_id = $data['course_id'];
        $subscription->pay_amount = $data['pay_amount'];
        $subscription->payload = $data['payload'] ?? null;
        $subscription->expires_at = $data['expires_at'];
        $subscription->is_active = isset($data['is_active']);
        $subscription->save();

        return JsonResponse::success('کاربر مورد نظر به لیست دانش پذیران این دوره اضافه شد.');
    }

    public function delete(Subscription $subscription)
    {
        $subscription->forceDelete();

        return JsonResponse::success('اشتراک مورد نظر با موفقیت حذف شد.');
    }
}
