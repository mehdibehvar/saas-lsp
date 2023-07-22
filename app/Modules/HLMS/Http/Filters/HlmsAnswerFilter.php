<?php

namespace App\Modules\HLMS\Http\Filters;

use App\Core\General\Contracts\EntityFilter;
use App\Core\Quiz\Entities\Answer;
use Illuminate\Database\Eloquent\Builder;

class HlmsAnswerFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = Answer::query()
            ->with(['user', 'quiz', 'question', 'logs'])
            ->whereHas('quiz', function (Builder $query) {
                $query->where('entity_type', '=', 'hlms_sections');
            });
    }

    public function search(string $searchKey = null): static
    {
        $this->query->when($searchKey, function (Builder $query) use ($searchKey) {
            $query->whereHas('user', function (Builder $query) use ($searchKey) {
                $query->orWhere('mobile', 'like', "%$searchKey%")
                    ->orWhere('email', 'like', "%$searchKey%")
                    ->orWhere('display_name', 'like', "%$searchKey%")
                    ->orWhere('real_name', 'like', "%$searchKey%")
                    ->orWhere('slug', 'like', "%$searchKey%");
            });
        });

        return $this;
    }

    public function questionType($type = null): static
    {
        $type = array_filter($type);
        $this->query->when(!empty($type), function (Builder $query) use ($type) {
            $query->whereHas('question', function (Builder $query) use ($type) {
                if (!is_array($type)) {
                    $type = (array)$type;
                }
                $query->whereIn('type', $type);
            });
        });

        return $this;
    }

    public function question($questionId = null): static
    {
        $this->query->when($questionId, function (Builder $query) use ($questionId) {
            $query->where('question_id', '=', $questionId);
        });

        return $this;
    }

    public function course($courseId = null): static
    {
        $this->query->when($courseId, function (Builder $query) use ($courseId) {
            $query->whereHas('quiz', function (Builder $query) use ($courseId) {
                $query->where('entity_id', '=', $courseId);
            });
        });

        return $this;
    }

    public function subscriber($subscriber = null): static
    {
        $this->query->when($subscriber, function (Builder $query) use ($subscriber) {
            $query->where('user_id', '=', $subscriber);
        });

        return $this;
    }
}
