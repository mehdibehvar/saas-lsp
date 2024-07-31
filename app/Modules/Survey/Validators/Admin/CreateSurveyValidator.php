<?php

namespace App\Modules\Survey\Validators\Admin;

use App\Core\General\Contracts\EntityValidator;
use App\Modules\Survey\Enums\SurveyShowType;
use App\Modules\Survey\Enums\SurveyStatus;
use App\Modules\Survey\Enums\SurveyType;
use Illuminate\Validation\Rule;

class CreateSurveyValidator extends EntityValidator
{
    public function rules(): array
    {
        $validSurveysTypes = collect(SurveyType::cases())->pluck('value')->toArray();
        $validSurveysStatuses = collect(SurveyStatus::cases())->pluck('value')->toArray();
        $validSurveysShowTypes = collect(SurveyShowType::cases())->pluck('value')->toArray();
        $validators = [
            'title' => 'required|min:2',
            'slug' => 'required|regex:/^[A-Za-z0-9.-]+$/|unique:cms_posts,slug',
            'content' => 'required',
            'banner' => 'nullable|string',
            'type' => ['required', Rule::in($validSurveysTypes)],
            'status' => ['required', Rule::in($validSurveysStatuses)],
            'show_type' => ['required', Rule::in($validSurveysShowTypes)],
            'allowed_roles' => 'nullable|array',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:start_date',
            'required_login' => 'required|boolean',
            'is_one_time_submission' => 'required|boolean',
            'unique_id' => 'string|size:32'
        ];
        if ($this->get('type') == SurveyType::SmartForm->value) {
            $validators['max_recommendations'] = 'required|integer|min:0|max:100';
            $validators['max_selected_candidates'] = 'nullable|integer|min:0|max:100';
            $validators['result_display_delay'] = 'required|integer|min:0';
            $validators['candidates'] = 'required|array';
            $validators['candidates.*'] = 'exists:survey_candidates,id';
        } else if ($this->get('type') == SurveyType::Quiz->value) {
            $validators['quiz_success_percent'] = 'required|integer|min:0|max:100';
            $validators['result_display_delay'] = 'required|integer|min:0';
            $validators['max_answer_time'] = 'nullable|integer|min:0';
            $validators['auto_correct'] = 'required|boolean';
        }

        return $validators;
    }
}
