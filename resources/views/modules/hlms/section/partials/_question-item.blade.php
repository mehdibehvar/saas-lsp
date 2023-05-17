<div class="list-row hover-action">
    <div class="content">
        <div class="scrollable">
            <div class="full">
                <span class="text-secondary-50 fs-14">
                    {{ $question->type->toPersian() }}
                    @if($question->difficulty_level)
                        ( {{ $question->difficulty_level->toPersian() }} )
                    @endif
                </span>
                <span class="title">{!!  $question->question !!}</span>
            </div>
        </div>
        <div class="list-col sm">{{ $question->group }}</div>
        <div class="list-col sm">{{ $question->max_point }}</div>
    </div>
</div>
