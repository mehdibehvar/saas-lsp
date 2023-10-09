<?php

namespace App\Modules\Support\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;
use App\Modules\Support\Entities\Topic;
use App\Modules\Support\Enums\TopicStatus;

class TopicsFilter extends EntityFilter
{
    # status asc ||| (case when status = 1 then ~0 else 2 end) desc , updated_at desc
    # 'status asc, LEAST(opened_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC'
    private const RAW_ORDERBY_STUDENTS = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    private const RAW_ORDERBY_TEAM = 'GREATEST(created_at,ifnull(last_replied_at, "0000-00-00 00:00:00")) DESC';

    private array $defaultWith = ['creator', 'attachments', 'community', 'last_replier', 'resolver'];

    public function __construct(array $with = null)
    {
        $this->query = Topic::query()
            ->withCount('replies')
            ->with(($with ?? $this->defaultWith));
    }

    public function status($status): self
    {
        $this->query
            ->when($status, function (Builder $query) use ($status) {
                $query->where('status', (int)$status);
            })
            ->when(!$status, function (Builder $query) {
                $query->whereIn('status', [TopicStatus::OPENED, TopicStatus::OWNER_REPLIED, TopicStatus::OTHERS_REPLIED, TopicStatus::RESOLVED, TopicStatus::CLOSED]);
            });

        return $this;
    }

    public function search($searchKey): self
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $searchKey = str_replace(' ', '%', $searchKey);
            $query->where('id', '=', $searchKey)
                ->orWhere('title', 'LIKE', "%$searchKey%")
                ->orWhere('content', 'LIKE', "%$searchKey%");
        });

        return $this;
    }

    public function entityItem($entityType, $entityId): self
    {
        $this->query->when($entityId, function (Builder $query) use ($entityId, $entityType) {
            $query->where('entity_id', '=', $entityId)
                ->where('entity_type', '=', $entityType);
        });

        return $this;
    }

    // TODO: filter for subscriber user.
    public function creator($user): self
    {
        //TODO: Replace it with when
        if (is_null($user) or empty($user)) {
            return $this;
        }
        /*if ($createdByMe || $user->just_a_subscriber()) {
            $this->query->where('creator_id', $user->id);

            return $this;
        }*/

        /*$mentorProductId = Mentor::query()
            ->select('entity_id')
            // TODO: ->where('model_type', '=', Item::class)
            ->where('user_id', $user->ID);*/

        $this->query->where(function (Builder $query) use ($user) {
            /*if (is_null($productId)) {
                $productIds = [];
                $productIds = Product::query()
                    ->select('id')
                    ->where('teacher_id', $user->ID)
                    ->orWhere('teacher2_id', $user->ID)
                    ->orWhere('teacher3_id', $user->ID);
                return $query;
            } else {
                $query->where('product_id', $productId);
            }*/
            $query->where('creator_id', '=', $user->id);
        });

        return $this;
    }

    public function orderByTeam(): self
    {
        $this->query->orderByRaw(self::RAW_ORDERBY_TEAM);

        return $this;
    }

    public function orderByStudents(): self
    {
        $this->query->orderByRaw(self::RAW_ORDERBY_STUDENTS);

        return $this;
    }
}
