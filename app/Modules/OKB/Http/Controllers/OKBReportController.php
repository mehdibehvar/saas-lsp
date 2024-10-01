<?php

namespace App\Modules\OKB\Http\Controllers;

use App\Core\Media\Enums\MediaCollectionEnum;
use App\Core\Media\Enums\MediaDefaultReplacementEnum;
use App\Core\Media\Enums\MediaTransformTypeEnum;
use App\Core\Media\Utilities\MediaTransformUtility;
use App\Core\SuperType\Entities\SuperType;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Carbon\Carbon;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Modules\OKB\Entities\OKBTopic;

class OKBReportController
{
    public function screen(Request $request)
    {
        $customTypes = SuperType::query()
            ->where('entity_type', '=', OKBTopic::class)
            ->get();
        $topics = OKBTopic::query()
            ->with('creator')
            ->orderByDesc('likes')
            ->get();

        $range = $this->getDateRange($request->get('start'), $request->get('end'));
        $chart = $this->getChartData($topics, $customTypes, $range);
        $stats = $this->getStats($topics, $customTypes, $range);
        $mostActiveUsers = $this->getMostActiveUsers($topics);

        return WebResponse::view(
            'modules.okb.reports',
            compact('topics', 'customTypes',
                'chart', 'stats', 'range', 'mostActiveUsers')
        );
    }

    private function getStats($topics, $customTypes, ?array $range): Collection
    {
        $stats = collect();
        $stats->put('custom', $this->statCustom($topics, $customTypes, $range));
        $stats->put('today', $this->statToday($topics, $customTypes));
        $stats->put('yesterday', $this->statYesterday($topics, $customTypes));
        $stats->put('lastSevenDays', $this->statLastSevenDays($topics, $customTypes));
        $stats->put('lastMonth', $this->statLastMonth($topics, $customTypes));
        $stats->put('year', $this->statYear($topics, $customTypes));
        $stats->put('total', $this->statTotal($topics, $customTypes));

        return $stats;
    }

    private function statToday(Collection $topics, Collection $customTypes): array
    {
        $start = now()->startOfDay();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function statCustom(Collection $topics, Collection $customTypes, $range): array
    {
        if (!$range || !isset($range['start']) || !isset($range['end'])) {
            return [];
        }

        $start = $range['start'];
        $end = $range['end'];
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function statYesterday(Collection $topics, Collection $customTypes): array
    {
        $yesterday = now()->subDay();
        $start = $yesterday->startOfDay();
        $end = $yesterday->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function statLastSevenDays(Collection $topics, Collection $customTypes): array
    {
        $start = now()->subDays(7)->startOfDay();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function statYear(Collection $topics, Collection $customTypes): array
    {
        $start = now()->subYear()->startOfDay();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function statLastMonth(Collection $topics, Collection $customTypes): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function statTotal(Collection $topics, Collection $customTypes): array
    {
        return $this->getCountTypeTopic($topics, $customTypes);
    }

    private function getChartData(Collection $topics, Collection $customTypes, ?array $range): Collection
    {
        $chart = collect();
        $chart->put('names', $customTypes->pluck('name_fa', 'id')->toArray());
        $backgroundColors = $customTypes->pluck('payload.color', 'id')->toArray();
        $backgroundColors = array_map(function ($value) {
            return $value ?? $this->generateRandomRgbaColor();
        }, $backgroundColors);
        $chart->put('backgroundColors', $backgroundColors);

        if ($range && isset($range['start']) && $range['end']) {
            $topics = $topics
                ->where('created_at', '>=', $range['start'])
                ->where('created_at', '<=', $range['end']);
        }
        $data = $this->getCountTypeTopic($topics, $customTypes);
        $chart->put('data', $data);

        return $chart;
    }

    private function getCountTypeTopic(Collection $topics, Collection $customTypes): array
    {
        $data = [];
        foreach ($customTypes as $type) {
            $data[$type->name_fa] = $topics->where('custom_type_id', '=', $type->id)->count();
        }

        return $data;
    }

    private function generateRandomRgbaColor(): string
    {
        return 'rgba(' . rand(0, 255) . ',' . rand(0, 255) . ',' . rand(0, 255) . ',1)';
    }

    private function getMostActiveUsers($topics): Collection
    {
        $userIds = $topics->unique('creator_id')->pluck('creator_id');
        $users = User::query()
            ->select('id', 'real_name', 'display_name', 'email')
            ->whereIn('id', $userIds)->limit(10)
            ->get()->toArray();
        $mostActiveUsers = collect();
        foreach ($users as $user) {
            $mostActiveUsers->push([
                'id' => $user['id'],
                'real_name' => $user['real_name'],
                'display_name' => $user['display_name'],
                'email' => $user['email'],
                'avatar_image_url' => get_media_url(MediaTransformUtility::handle($user, MediaCollectionEnum::AVATAR, MediaTransformTypeEnum::IMAGE), get_default_media(MediaDefaultReplacementEnum::AVATAR)),
                'topics' => $topics->where('creator_id', '=', $user['id']),
            ]);
        }

        return $mostActiveUsers;
    }

    private function getDateRange($start, $end): ?array
    {
        $range = null;
        if ($start && $end) {
            $range = [
                'start' => Carbon::parse($start)->startOfDay(),
                'end' => Carbon::parse($end)->endOfDay(),
            ];
        }

        return $range;
    }

    public function filterMostActiveUsers(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        // TODO: filter by user role.
        $topics = OKBTopic::query()
            ->when($start, function (Builder $query) use ($start) {
                $query->where('created_at', '>=', $start);
            })
            ->when($end, function (Builder $query) use ($end) {
                $query->where('created_at', '<=', $end);
            })
            ->get();
        $mostActiveUsers = $this->getMostActiveUsers($topics);

        return JsonResponse::json('', 200, [
            'html' => WebResponse::view(
                'module.okb.report-partials.user-items',
                compact('mostActiveUsers')
            )->render(),
        ]);
    }

    public function filterMostLikedTopics(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        $topics = OKBTopic::query()
            ->when(($type = $request->get('type')), function (Builder $query) use ($type) {
                $query->where('custom_type_id', '=', $type);
            })
            ->when($start, function (Builder $query) use ($start) {
                $query->where('created_at', '>=', $start);
            })
            ->when($end, function (Builder $query) use ($end) {
                $query->where('created_at', '<=', $end);
            })
            ->orderByDesc('likes')
            ->limit(10)
            ->get();

        return JsonResponse::json('', 200, [
            'html' => WebResponse::view(
                'module.okb.report-partials.like-items',
                compact('topics')
            )->render(),
        ]);
    }

    public function filterMostVisitedTopics(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        $topics = OKBTopic::query()
            ->when(($type = $request->get('type')), function (Builder $query) use ($type) {
                $query->where('custom_type_id', '=', $type);
            })
            ->when($start, function (Builder $query) use ($start) {
                $query->where('created_at', '>=', $start);
            })
            ->when($end, function (Builder $query) use ($end) {
                $query->where('created_at', '<=', $end);
            })
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        return JsonResponse::json('', 200, [
            'html' => WebResponse::view(
                'module.okb.report-partials.visit-items',
                compact('topics')
            )->render(),
        ]);
    }

    public function filterMostRepliesTopics(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        $topics = OKBTopic::query()
            ->when($start, function (Builder $query) use ($start) {
                $query->where('created_at', '>=', $start);
            })
            ->when($end, function (Builder $query) use ($end) {
                $query->where('created_at', '<=', $end);
            })
            ->limit(10)
            ->get();

        return JsonResponse::json('', 200, [
            'html' => WebResponse::view(
                'module.okb.report-partials.reply-items',
                compact('topics')
            )->render(),
        ]);
    }
}
