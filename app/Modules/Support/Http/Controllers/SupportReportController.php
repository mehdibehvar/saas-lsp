<?php

namespace App\Modules\Support\Http\Controllers;

use App\Services\ResponseFactory\WebResponse;
use App\Services\TopicReporter\TopicReporter;
use Carbon\Carbon;
use Core\User\Entities\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Support\Entities\Topic;
use Modules\Support\Enums\TopicStatus;

class SupportReportController
{
    public function screen(Request $request)
    {
        $topicStatus = TopicStatus::cases();
        $topics = Topic::query()
            ->with('creator')
            ->orderByDesc('likes')
            ->get();

        $range = $this->getDateRange($request->get('start'), $request->get('end'));
        $chart = $this->getChartData($topics, $topicStatus, $range);
        $stats = $this->getStats($topics, $topicStatus, $range);
        $mostActiveUsers = $this->getMostActiveUsers($topics);

        return WebResponse::appView(
            'module.support.reports',
            compact('topics', 'topicStatus',
                    'chart', 'stats', 'range', 'mostActiveUsers')
        );
    }

    private function getStats($topics, $topicStatus, ?array $range): Collection
    {
        $stats = collect();
        $stats->put('custom', $this->statCustom($topics, $topicStatus, $range));
        $stats->put('today', $this->statToday($topics, $topicStatus));
        $stats->put('yesterday', $this->statYesterday($topics, $topicStatus));
        $stats->put('lastSevenDays', $this->statLastSevenDays($topics, $topicStatus));
        $stats->put('lastMonth', $this->statLastMonth($topics, $topicStatus));
        $stats->put('year', $this->statYear($topics, $topicStatus));
        $stats->put('total', $this->statTotal($topics, $topicStatus));

        return $stats;
    }

    private function statToday(Collection $topics, array $topicStatus): array
    {
        $start = now()->startOfDay();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $topicStatus);
    }

    private function statCustom(Collection $topics, array $topicStatus, $range): array
    {
        if (! $range || ! isset($range['start']) || ! isset($range['end'])) {
            return [];
        }

        $start = $range['start'];
        $end = $range['end'];
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $topicStatus);
    }

    private function statYesterday(Collection $topics, array $topicStatus): array
    {
        $yesterday = now()->subDay();
        $start = $yesterday->startOfDay();
        $end = $yesterday->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $topicStatus);
    }

    private function statLastSevenDays(Collection $topics, array $topicStatus): array
    {
        $start = now()->subDays(7)->startOfDay();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $topicStatus);
    }

    private function statYear(Collection $topics, array $topicStatus): array
    {
        $start = now()->subYear()->startOfDay();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $topicStatus);
    }

    private function statLastMonth(Collection $topics, array $topicStatus): array
    {
        $start = now()->startOfMonth();
        $end = now()->endOfDay();
        $topics = $topics
            ->where('created_at', '>=', $start)
            ->where('created_at', '<=', $end);

        return $this->getCountTypeTopic($topics, $topicStatus);
    }

    private function statTotal(Collection $topics, array $topicStatus): array
    {
        return $this->getCountTypeTopic($topics, $topicStatus);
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
        $data = $this->getCountTypeTopic($topics, $topicStatus);
        $chart->put('data', $data);

        return $chart;
    }

    private function getCountTypeTopic(Collection $topics, array $topicStatus): array
    {
        $data = [];
        foreach ($topicStatus as $status) {
            $data[$status->toPersian()] = $topics->where('status', '=', $status)->count();
        }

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
}
