<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ \App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toIcon() }}"></i>
            <div class="list-col lg">
                <small
                    class="subtitle">{{ \App\Modules\Survey\Enums\SurveyType::tryFrom($survey->type)->toPersian()}}</small>
                <span class="title">{{$survey->title}}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col md">
                <span class="title">{{$survey->items_count}} سوال | {{$survey->answersheets_count}} پاسخنامه </span>
            </div>
        </div>
        @if($survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->value)
            <a target="_blank" href="{{safe_route('survey.scoring.edit',$survey->id)}}"
               class="row-icon btn-circle sm si-star"
               title="نمره دهی به سوالات"></a>
        @elseif($survey->type == \App\Modules\Survey\Enums\SurveyType::SmartForm->value)
            <a target="_blank" href="{{safe_route('survey.scoring.edit',$survey->id)}}"
               class="row-icon btn-circle sm si-star"
               title="امتیاز دهی به کاندیدا"></a>
        @endif
        <a target="_blank" href="{{safe_route('front.survey.form',$survey->slug)}}"
           class="row-icon btn-circle sm si-eye" title="نمایش فرم"></a>
        <a target="_blank" href="{{safe_route('survey.answer.list',['si'=> $survey->id])}}"
           class="row-icon btn-circle sm si-comments-2"
           title="نمایش پاسخنامه"></a>
        <a target="_blank" href="{{safe_route('survey.builder', $survey->id)}}"
           class="row-icon btn-circle sm si-fat-rows" title="فرم بیلدر"></a>
        <a target="_blank" href="{{ safe_route('survey.edit', $survey->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
