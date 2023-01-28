<?php
    $survey_number = rand(1,2);
    if($survey_number ==1){
        $survey_icon = 'si-comment-text text-primary-70';
        $survey_type='پرسش‌و‌پاسخ';
        $survey_title=FAKER('survey');
    }else{
        $survey_icon = 'si-comment-2-question text-success-70';
        $survey_type='آزمون';
        $survey_title=FAKER('quiz');
    }
?>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <i class="icon {{ $survey_icon }}"></i>
            <div class="list-col lg">
                <small class="subtitle">{{ $survey_type }}</small>
                <span class="title">{{ $survey_title }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <span class="title"><?=PERSIAN_NUMBER(rand(20,1000)).' پاسخ' ?></span>
            </div>
        </div>

        <a target="_blank" href="" class="row-icon btn-circle sm si-eye" title="نمایش فرم"></a>
        <a target="_blank" href="" class="row-icon btn-circle sm si-chart-pie" title="چارت"></a>
        <a target="_blank" href="{{ route('survey-editor', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
