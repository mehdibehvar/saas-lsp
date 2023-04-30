<?php

namespace App\Modules\Support\Http\Controllers;

use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use Carbon\Carbon;
use App\Core\User\Entities\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use App\Modules\Support\Entities\Reply;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;

class SupportReportController
{
    public function screen(Request $request)
    {
        $topicStatus = TopicStatus::cases();
        $topics = Topic::query()
            ->with('creator')
            ->orderByDesc('likes')
            ->get();
        $replies = Reply::query()
            ->get();

        $range = $this->getDateRange($request->get('start'), $request->get('end'));
        $chart = $this->getChartData($topics, $topicStatus, $range);
        $stats = $this->getStats($topics, $replies, $range);
        $mostActiveUsers = $this->getMostActiveUsers($topics);

        return WebResponse::appView(
            'modules.support.reports',
            compact('topics', 'topicStatus',
                    'chart', 'stats', 'range', 'mostActiveUsers')
        );
    }

    private function getStats($topics, $replies, ?array $range): Collection
    {
        $stats = collect();
        $stats->put('custom', $this->statCustom($topics, $replies, $range));
        $stats->put('today', $this->statToday($topics, $replies));
        $stats->put('yesterday', $this->statYesterday($topics, $replies));
        $stats->put('lastSevenDays', $this->statLastSevenDays($topics, $replies));
        $stats->put('lastMonth', $this->statLastMonth($topics, $replies));
        $stats->put('year', $this->statYear($topics, $replies));
        $stats->put('total', $this->statTotal($topics, $replies));

        return $stats;
    }

    private function statToday(Collection $topics, Collection $replies): array
    {
        $start = now()->startOfDay();
        $end = now()->endOfDay();
        $replies = $replies
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function statCustom(Collection $topics, Collection $replies, $range): array
    {
        if (! $range || ! isset($range['start']) || ! isset($range['end'])) {
            return [];
        }

        $start = $range['start'];
        $end = $range['end'];
        $replies = $replies
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function statYesterday(Collection $topics, Collection $replies): array
    {
        $yesterday = now()->subDay();
        $start = $yesterday->startOfDay();
        $end = $yesterday->endOfDay();
        $replies = $replies
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function statLastSevenDays(Collection $topics, Collection $replies): array
    {
        $start = now()->subDays(7)->startOfDay();
        $end = now()->endOfDay();
        $replies = $replies
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function statYear(Collection $topics, Collection $replies): array
    {
        $start = now()->subYear()->startOfDay();
        $end = now()->endOfDay();
        $replies = $replies
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function statLastMonth(Collection $topics, Collection $replies): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfDay();
        $replies = $replies
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function statTotal(Collection $topics, Collection $replies): array
    {
        return $this->getCountRepliesTopic($topics, $replies);
    }

    private function getChartData(Collection $topics, array $topicStatus, ?array $range): Collection
    {
        $chart = collect();
        $names = [];
        foreach ($topicStatus as $status) {
            $names[$status->value] = $status->toPersian();
        }
        $chart->put('names', $names);
        $backgroundColors = [];
        foreach ($topicStatus as $status) {
            $backgroundColors[$status->value] = $status->background();
        }
        $chart->put('backgroundColors', $backgroundColors);
        if ($range && isset($range['start']) && $range['end']) {
            $topics = $topics
                ->where('created_at', '>=', $range['start'])
                ->where('created_at', '<=', $range['end']);
        }
        $data = $this->getCountStatusTopic($topics, $topicStatus);
        $chart->put('data', $data);

        return $chart;
    }

    private function getCountStatusTopic(Collection $topics, array $topicStatus): array
    {
        $data = [];
        foreach ($topicStatus as $status) {
            $data[$status->toPersian()] = $topics->where('status', '=', $status)->count();
        }

        return $data;
    }

    private function getCountRepliesTopic(Collection $topics, Collection $replies): array
    {
        $data['تاپیک'] = $topics->count();
        $data['پاسخ'] = $replies->count();

        return $data;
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
        $topics = Topic::query()
            ->when($start, function (Builder $query) use ($start) {
                $query->where('created_at', '>=', $start);
            })
            ->when($end, function (Builder $query) use ($end) {
                $query->where('created_at', '<=', $end);
            })
            ->get();
        $mostActiveUsers = $this->getMostActiveUsers($topics);

        return JsonResponse::json('', 200, [
            'html' => WebResponse::appView(
                'modules.support.report-partials.user-items',
                compact('mostActiveUsers')
            )->render(),
        ]);
    }

    public function filterMostLikedTopics(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        $topics = Topic::query()
            ->when(($status = $request->get('status')), function (Builder $query) use ($status) {
                $query->where('status', '=', $status);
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
            'html' => WebResponse::appView(
                'modules.support.report-partials.like-items',
                compact('topics')
            )->render(),
        ]);
    }

    public function filterMostVisitedTopics(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        $topics = Topic::query()
            ->when(($status = $request->get('status')), function (Builder $query) use ($status) {
                $query->where('status', '=', $status);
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
            'html' => WebResponse::appView(
                'modules.support.report-partials.visit-items',
                compact('topics')
            )->render(),
        ]);
    }

    public function filterMostRepliesTopics(Request $request)
    {
        $start = $request->get('start');
        $end = $request->get('end');
        $topics = Topic::query()
            ->when($start, function (Builder $query) use ($start) {
                $query->where('created_at', '>=', $start);
            })
            ->when($end, function (Builder $query) use ($end) {
                $query->where('created_at', '<=', $end);
            })
            ->limit(10)
            ->get();

        return JsonResponse::json('', 200, [
            'html' => WebResponse::appView(
                'modules.support.report-partials.reply-items',
                compact('topics')
            )->render(),
        ]);
    }
}
