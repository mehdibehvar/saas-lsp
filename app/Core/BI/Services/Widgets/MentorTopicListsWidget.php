<?php

namespace App\Core\BI\Services\Widgets;

use App\Core\BI\Services\Contracts\WidgetTabable;
use App\Core\BI\Services\Types\Listing;
use App\Core\BI\Services\Types\Structure;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;

class MentorTopicListsWidget extends BaseWidget implements WidgetTabable
{
    public function structure(): Structure
    {
//        $openTopicCount = Topic::query()
//            ->where('status', TopicStatus::OPENED)
//            ->count();
//
//        $waitResponseTopicCount = Topic::query()
//            ->where('status', TopicStatus::OTHERS_REPLIED)
//            ->count();
//
//        $topicCount = Topic::query()
//            ->count();

        return (new Structure($this))
            ->make('list', 'list', 'در انتظار پاسخ شما')
            ->make('list', 'list1', 'پاسخ داده شده', false)
            ->make('list', 'list2', 'بسته و حل شده', false);
//            ->addButton('', ColorEnum::Primary, "تاپیک‌های باز {$openTopicCount}")
//            ->addButton('', ColorEnum::Warning, "منتظر پاسخ شما {$waitResponseTopicCount}")
//            ->addButton('', ColorEnum::Danger, "همه تاپیک‌ها {$topicCount}");
    }

    public function list(): Listing
    {
        $topics = Topic::query()
            ->where(fn ($query) => $query
                ->where('status', TopicStatus::OPENED)
                ->orWhere('status', TopicStatus::OWNER_REPLIED)
            )
            ->with('community:id,name_fa', 'creator:id,real_name,display_name,avatar_url,email')
            ->orderByRaw('IFNULL(last_replied_at, created_at) DESC')
            ->simplePaginate(10);

        $list = (new Listing());

        foreach ($topics as $topic) {
            $communityName = $topic->community?->name_fa;
            $createdAt = nice_date($topic->created_at);
            $list->makeRow(
                $list->makeImageColumn($topic->creator->avatar_url, $topic->creator->full_name),
                $list->makeTitleSubtitleColumn($topic->title, $communityName.' , '.$createdAt),
                $list->makeButtonColumn($topic->status->toPersian(), $topic->status->toIcon(), $topic->status->color(), route('support.topic.screen', $topic->id)),
                $list->makeScoreColumn(5),
            );
        }

        $url = route('dashboard.widget', [
            'dashboard' => $this->dashboard, 'widget' => $this->widget, 'method' => 'list',
        ]);

        $list->paginate($topics, $url);

        return $list;
    }

    public function list1(): Listing
    {
        $topics = Topic::query()
            ->where('status', TopicStatus::OTHERS_REPLIED)
            ->with('community:id,name_fa', 'creator:id,real_name,display_name,avatar_url,email')
            ->orderByDesc('last_replied_at')
            ->simplePaginate(10);

        $list = (new Listing());

        foreach ($topics as $topic) {
            $communityName = $topic->community?->name_fa;
            $createdAt = nice_date($topic->created_at);
            $list->makeRow(
                $list->makeImageColumn($topic->creator->avatar_url, $topic->creator->full_name),
                $list->makeTitleSubtitleColumn($topic->title, $communityName.' , '.$createdAt),
                $list->makeButtonColumn($topic->status->toPersian(), $topic->status->toIcon(), $topic->status->color(), route('support.topic.screen', $topic->id)),
                $list->makeScoreColumn(5),
            );
        }

        $url = route('dashboard.widget', [
            'dashboard' => $this->dashboard, 'widget' => $this->widget, 'method' => 'list1',
        ]);

        $list->paginate($topics, $url);

        return $list;
    }

    public function list2(): Listing
    {
        $topics = Topic::query()
            ->whereIn('status', [TopicStatus::CLOSED, TopicStatus::RESOLVED])
            ->with('community:id,name_fa', 'creator:id,real_name,display_name,avatar_url,email')
            ->orderByRaw('IFNULL(closed_at, resolved_at) DESC')
            ->simplePaginate(10);

        $list = (new Listing());

        foreach ($topics as $topic) {
            $communityName = $topic->community?->name_fa;
            $createdAt = nice_date($topic->created_at);
            $list->makeRow(
                $list->makeImageColumn($topic->creator->avatar_url, $topic->creator->full_name),
                $list->makeTitleSubtitleColumn($topic->title, $communityName.' , '.$createdAt),
                $list->makeButtonColumn($topic->status->toPersian(), $topic->status->toIcon(), $topic->status->color(), route('support.topic.screen', $topic->id)),
                $list->makeScoreColumn(5),
            );
        }

        $url = route('dashboard.widget', [
            'dashboard' => $this->dashboard, 'widget' => $this->widget, 'method' => 'list2',
        ]);

        $list->paginate($topics, $url);

        return $list;
    }
}