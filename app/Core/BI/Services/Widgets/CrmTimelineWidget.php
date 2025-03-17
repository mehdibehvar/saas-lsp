<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Enums\ColorEnum;
use App\Core\BI\Services\TimelineBuilder\Generators\FollowupTimelineGenerator;
use App\Core\BI\Services\TimelineBuilder\Generators\TaskTimelineGenerator;
use App\Core\BI\Services\Types\Ajax;
use App\Core\BI\Services\Types\Structure;
use App\Core\BI\Services\Types\Timeline;
use App\Core\BPMS\Entities\Followup;
use App\Core\BPMS\Entities\Task;
use App\Core\BPMS\Enums\WorkflowType;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class CrmTimelineWidget extends BaseWidget implements WidgetTabable
{
    const ChannelName = 'sale-crm-channel';
    const EventName = 'sale-crm-event';

    public function structure(): Structure
    {
        $actionTest = route('dashboard.widget', [
            'dashboard' => $this->dashboard,
            'widget' => $this->widget,
            'method' => 'actionTest',
        ]);
        $structure = (new Structure($this))
            ->make('timeline', 'timeline', $this->widget->title);

        if (! App::environment('production')) {
            $structure->addButton($actionTest, ColorEnum::Success, 'ajax', 'ارسال ایونت تست');
        }

        return $structure;
    }

    public function timeline(): Timeline
    {
        $timeline = (new Timeline());
        $timeline->setChannelName(self::ChannelName);
        $timeline->setEventName(self::EventName);

        $date = now()->subDay()->startOfDay();

        $timeline = $this->getTask($date, $timeline);
        $timeline = $this->getFollowup($date, $timeline);

        return $timeline;
    }

    private function getTask(Carbon $date, Timeline $timeline): Timeline
    {
        $tasks = Task::query()
            ->where('created_at', '>', $date)
            ->whereHas('workflow', fn ($query) => $query->where('type', WorkflowType::SALES))
            ->whereHas('source', fn ($query) => $query->where('title', '!=', 'ورودی اکسل'))
            ->with([
                'entity' => fn ($query) => $query->withTrashed(),
                'user' => fn ($query) => $query->withTrashed(),
                'owner' => fn ($query) => $query->withTrashed(),
                'creator' => fn ($query) => $query->withTrashed(),
                'source' => fn ($query) => $query->withTrashed(),
                'workflow'
            ])
            ->get();

        foreach ($tasks as $task) {
            $timeline = TaskTimelineGenerator::create($timeline, $task);
        }

        $tasks = Task::query()
            ->selectRaw('*, COUNT(id) as count')
            ->where('created_at', '>', $date)
            ->whereHas('workflow', fn ($query) => $query->where('type', WorkflowType::SALES))
            ->whereHas('source', fn ($query) => $query->where('title', 'ورودی اکسل'))
            ->with([
                'creator' => fn ($query) => $query->withTrashed(),
            ])
            ->groupBy('created_by', DB::raw('DATE_FORMAT(created_at, "%Y%m%d%H%i")'))
            ->get();

        foreach ($tasks as $task) {
            $timeline = TaskTimelineGenerator::import($timeline, $task->count, $task->creator->full_name, $task->created_at);
        }

        return $timeline;
    }

    private function getFollowup(Carbon $date, Timeline $timeline): Timeline
    {
        $followups = Followup::query()
            ->where('created_at', '>', $date)
            ->whereHas('task.workflow', fn ($query) => $query->where('type', WorkflowType::SALES))
            ->with([
                'creator',
                'referTo',
                'task' => fn ($query) => $query->with([
                    'user' => fn ($query) => $query->withTrashed(),
                    'owner' => fn ($query) => $query->withTrashed(),
                    'creator' => fn ($query) => $query->withTrashed(),
                    'workflow',
                    'coupons',
                ])
            ])
            ->get();

        foreach ($followups as $followup) {
            $timeline = FollowupTimelineGenerator::create($timeline, $followup);
        }

        return $timeline;
    }

    public function actionTest(): Ajax
    {
        TaskTimelineGenerator::sample();

        return new Ajax();
    }
}
