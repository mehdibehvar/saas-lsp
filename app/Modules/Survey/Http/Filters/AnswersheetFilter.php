<?php

namespace App\Modules\Survey\Http\Filters;

use App\Modules\Survey\Entities\SurveyAnswersheet;
use App\Core\General\Contracts\EntityFilter;
use Illuminate\Database\Eloquent\Builder;

class AnswersheetFilter extends EntityFilter
{
    public function __construct()
    {
        $this->query = SurveyAnswersheet::query();
    }

    public function search(string $searchKey = null): static
    {
        $this->query->where(function (Builder $query) use ($searchKey) {
            /* $query->where('title', 'LIKE', "%$searchKey%")
                 ->orWhere('slug', 'LIKE', "%$searchKey%")
                 ->orWhere('content', 'LIKE', "%$searchKey%");*/
        });

        return $this;
    }

    public function bySurveyId(string $surveyId = null): static
    {
        if (!is_null($surveyId))
            $this->query->where('survey_id', $surveyId);
        return $this;
    }
}
