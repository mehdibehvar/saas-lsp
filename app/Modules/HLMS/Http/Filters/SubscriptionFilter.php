<?php

namespace App\Modules\HLMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Modules\HLMS\Entities\Subscription;
use Illuminate\Database\Eloquent\Builder;

class SubscriptionFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Subscription::query()
            ->with(['user', 'course']);
    }

    public function search(?string $searchKey): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->where('id', '=', $searchKey)
                ->orWhereHas('user', function (Builder $query) use ($searchKey) {
                    $query->where('mobile', 'like', "%$searchKey%")
                        ->orWhere('email', 'like', "%$searchKey%")
                        ->orWhere('display_name', 'like', "%$searchKey%")
                        ->orWhere('real_name', 'like', "%$searchKey%");
                });
        });

        return $this;
    }

    public function course(?string $courseId): static
    {
        $this->query->when($courseId, function (Builder $query) use ($courseId) {
            $query->whereHas('course', function (Builder $query) use ($courseId) {
                $query->where('id', '=', $courseId);
            });
        });

        return $this;
    }

    public function latest(): static
    {
        $this->query->latest();

        return $this;
    }
}
