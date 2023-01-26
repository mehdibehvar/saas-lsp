<?php
$survey_number = rand(1,2);
if($survey_number ==1){
    $survey_icon = 'si-comment-text text-primary-70';
    $survey_type='پرسش‌و‌پاسخ';
    $survey_title=FAKER('survey');
    $score= '';
}else{
    $survey_icon = 'si-comment-2-question text-success-70';
    $survey_type='آزمون';
    $survey_title=FAKER('quiz');
    $score_number = rand(1,100);
    $score= PERSIAN_NUMBER($score_number).' از '.PERSIAN_NUMBER(100);
}
?>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>">
            <div class="list-col lg">
                <small class="subtitle">{{ FAKER('date') }}</small>
                <span class="title">{{ FAKER('full_name') }}</span>
            </div>
            <div class="separator {{ $survey_icon }}"></div>
            <div class="list-col lg">
                <small class="subtitle">{{ $survey_type }}</small>
                <span class="title">{{ $survey_title }}</span>
            </div>
            @if($score != '')
                @include('AppComponent::progress-circle', ['percent' => $score_number])
                <div class="list-col sm">
                    <small class="subtitle">نمره</small>
                    <span class="title">{{ $score }}</span>
                </div>
            @endif
        </div>

        <a target="_blank" href="{{ route('survey-answers-answer-sheet', rand(1,100)) }}" class="row-icon btn-circle sm si-info" title="نمایش فرم"></a>
    </div>
</div>
