<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $question->question }}</span>
            </div>
        </div>
        <div class="list-col sm">{{ $question->max_point }}</div>

        <a href="{{ route('core.persona.edit', $question->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ route('core.persona.delete', $question->id) }}","backurl":"{{ route('core.persona.list') }}","header":"حذف پرسونا","message":"آیا قصد دارید این پرسونا را حذف کنید؟","btn":"حذف"}'></a>
    </div>
</div>
