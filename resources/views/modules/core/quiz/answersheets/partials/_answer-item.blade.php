<div class="list-row hover-action">
    <div class="justify-content-between align-items-baseline">
        <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3 d-flex justify-content-between">
            <span class="d-flex fa-number">
                {!! '('.++$index.')'. $question->question .' ('. $question->max_point .' نمره)' !!}
            </span>

            @if($answer)
                <span data-jsc="footer.footer-edit" class="row-icon btn-circle sm si-edit-3"></span>
            @endif
        </h3>
        <p>
            @if($answer)
                {!! $answer->answer[0] !!}
            @else
                پاسخی ثبت نشده است
            @endif
        </p>
    </div>

    @if($answer)
        <div class="footer footer-edit">
            <div class="mt-3">
                @relativeInclude('_answer-form')
            </div>
        </div>
    @endif
</div>
