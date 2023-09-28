<?php

namespace App\Modules\Dashboard\View\Widgets;

use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Core\User\Facades\UserService;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\LMS\QC\Entities\Review;
use App\Modules\LMS\QC\Enums\ReviewStatus;
use App\Modules\Support\Entities\Topic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\Component;

class SupportSummary extends Component
{
    public function render()
    {
        /* @var User $user */
        $user = UserService::user();
        $userLastTopics = Topic::query()
            ->withCount('replies')
            ->with(['creator', 'community', 'last_replier'])
            ->where('creator_id', '=', $user->id)
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        [$userProducts, $userCoursesTopics] = $this->getUserCoursesTopics($user);

        $userCoursesReviews = Review::query()
            ->select(['id', 'user_id', 'comment', 'rate', 'product_id', 'item_id', 'status'])
            ->with(['user', 'product', 'productItem'])
            ->where('status', '=', ReviewStatus::PublicReview->value)
            ->whereIn('product_id', $userProducts)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return WebResponse::view(
            'modules.dashboard.widgets.support-summary',
            compact('userLastTopics', 'userCoursesTopics', 'userCoursesReviews')
        );
    }

    public function getUserCoursesTopics(User $user): array
    {
        $userCourses = Enrollment::query()
            ->select(['entity_type', 'entity_id'])
            ->where('user_id', '=', $user->id)
            ->where('is_active', '=', true)
            ->get();
        $userCourses = $userCourses->groupBy('entity_type');
        $userCourses = $userCourses->map(function ($value) {
            return $value->pluck('entity_id')->toArray();
        });
        $userProducts = $userCourses['lms_products'] ?? [];
        $userCoursesTopics = Topic::query()
            ->with(['creator', 'community', 'last_replier'])
            ->whereHas('entity', function (Builder $query) use ($userProducts) {
                $query->whereHas('product', function (Builder $query) use ($userProducts) {
                    $query->whereIn('id', $userProducts);
                });
            });
        foreach ($userCourses as $entity_type => $entity_ids) {
            $userCoursesTopics->orWhere(function (Builder $query) use ($entity_type, $entity_ids) {
                $query->where('entity_type', '=', $entity_type)
                    ->whereIn('entity_id', $entity_ids);
            });
        }
        $userCoursesTopics = $userCoursesTopics->limit(10)
            ->orderByDesc('created_at')->get();

        return [$userProducts, $userCoursesTopics];
    }
}
