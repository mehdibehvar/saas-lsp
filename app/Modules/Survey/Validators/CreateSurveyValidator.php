<?php

namespace App\Modules\Survey\Validators;

use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use App\Core\General\Contracts\EntityValidator;
use Illuminate\Validation\Rule;

class CreateSurveyValidator extends EntityValidator
{
    public function rules(): array
    {
        $validSurveysTypes = collect(SurveyType::cases())->pluck('value')->toArray();
        $validSurveysStatuses = collect(SurveyStatus::cases())->pluck('value')->toArray();
        $validators = [
            'title' => 'required|min:2',
            'slug' => 'required|regex:/^[A-Za-z0-9.-]+$/|unique:posts,slug',
            'content' => 'required',
            'banner' => 'nullable|string',
            'type' => ['required', Rule::in($validSurveysTypes)],
            'status' => ['required', Rule::in($validSurveysStatuses)],
            'allowed_roles' => 'nullable|array',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:start_date',
        ];
        if ($this->get('type') == SurveyType::SmartForm->value) {
            $validators['max_recommendations'] = 'required|integer|min:0|max:100';
            $validators['delay_show_candidate'] = 'required|integer|min:0|max:100';
            $validators['candidates'] = 'required|array';
            $validators['candidates.*'] = 'exists:survey_candidates,id';
        } else if ($this->get('type') == SurveyType::Quiz->value) {
            $validators['quiz_success_percent'] = 'required|integer|min:0|max:100';
        }

        return $validators;
    }
}
