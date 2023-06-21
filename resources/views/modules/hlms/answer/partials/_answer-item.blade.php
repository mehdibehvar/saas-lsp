<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ asset('img/demo/avatar').'/'.FAKER('avatar') }}"
                 alt="{{ $answer->user->display_name }}">
            <div class="list-col md">
                <span class="title">{{ $answer->user->display_name }}</span>
                <small class="subtitle">{{ $courses[$answer->quiz->entity_id] ?? '' }}</small>
            </div>
            <div class="list-col xl">
                <span class="title">{!! $answer->question->question !!}</span>
                <span class="text-secondary-70 fa-number">{{ verta($answer->created_at)->format('Y-m-d') }}</span>
            </div>
        </div>
        <div class="list-col sm fs-14 {{ $answer->status->toClass() }}">
            <span>{{ $answer->status->toPersian() }}</span>
            @if($answer->question->max_point)
                <span class="fs-13 text-secondary-70">{{ $answer->point ?? 0 }} از {{ $answer->question->max_point  }} نمره</span>
            @endif
        </div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-history-r" data-jsc="footer.history"></span>
            <span data-jsc="footer.edit-form" class="row-icon btn-circle sm si-edit-3"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('core.quiz.answer.delete', $answer->id) }}","header":"حذف پاسخ","message":"آیا قصد دارید این پاسخ را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            @relativeInclude('_answer-form')
        </div>
    </div>
    <div class="footer history" style="display: none;">
        <div class="mt-3">
            @foreach($answer->logs as $log)
                @relativeInclude('_answer-log-item')
            @endforeach
        </div>
    </div>
</div>
