<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <small class="subtitle">{{$answersheet->created_at_in_persian}}</small>
                <span class="title">{{$answersheet->user->display_name}}</span>
            </div>
            <div
                class="separator {{ \App\Modules\Survey\Enums\SurveyType::tryFrom($answersheet->survey->type)->toIcon() }}"></div>
            <div class="list-col lg">
                <small
                    class="subtitle">{{ \App\Modules\Survey\Enums\SurveyType::tryFrom($answersheet->survey->type)->toPersian() }}</small>
                <span class="title">{{ $answersheet->survey->title }}</span>
            </div>
            @if($answersheet->survey->type == \App\Modules\Survey\Enums\SurveyType::Quiz->value)
                {{--@include('AppComponent::progress-circle', ['percent' => $score_number])
                <div class="list-col sm">
                    <small class="subtitle">نمره</small>
                    <span class="title">{{ $score }}</span>
                </div>--}}
            @endif
        </div>

        <a target="_blank" href="{{ route('survey-answers-answer-sheet', $answersheet->id) }}" class="row-icon btn-circle sm si-info" title="نمایش فرم"></a>
    </div>
</div>
