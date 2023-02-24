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
            <div class="list-col sm">
                <span class="title"><?= PERSIAN_NUMBER(rand(20, 1000)) . ' پاسخنامه' ?></span>
            </div>
        </div>

        <a target="_blank" href="" class="row-icon btn-circle sm si-eye" title="نمایش فرم"></a>
        <a target="_blank" href="" class="row-icon btn-circle sm si-chart-pie" title="چارت"></a>
        <a target="_blank" href="{{ route('survey.edit', $survey->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
