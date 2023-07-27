<?php

namespace App\Core\User\Services;

use App\Core\Comment\Entities\Comment;
use App\Core\General\Contracts\RichCollector;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Core\User\Http\Resources\Api\V1\UserEnrollmentsResource;
use App\Modules\LMS\Enrollment\Entities\Enrollment;
use App\Modules\Support\Entities\Topic;
use Carbon\Carbon;
use Illuminate\Http\Request;

class UserRichCollector extends RichCollector
{
    public function enrollments(Request $request, array $data): void
    {
        $enrollments = Enrollment
            ::with(['entity', 'entity.items'])
            ->where('user_id', UserService::userId())
            ->whereNull('refunded_at')
            ->paginate($data['per_page'] ?? config('pagination.default_per_page'));

        UserEnrollmentsResource::collection($enrollments);

        $this->data['enrollments'] = $enrollments->toArray();
    }

    public function getStats(Request $request): void
    {
        $stats = [
            'courses_count' => Enrollment::where('user_id', UserService::userId())->count(),
            'questions_count' => Topic::where('creator_id', UserService::userId())->count(),
            'comments_count' => Comment::where('author_id', UserService::userId())->count(),
            'days_with_7learn' => Carbon::parse(UserService::user()->created_at)->diffInDays(Carbon::now()),
        ];

        $this->data['stats'] = $stats;
    }

}
