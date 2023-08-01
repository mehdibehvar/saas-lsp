<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="sticky-note sm bg-{{ $followup->success_probability ? $followup->success_probability->toClass() : '' }}">
                <span class="title fa-number">{{ verta($followup->created_at)->format('d') }}</span>
                <small class="subtitle">{{ verta($followup->created_at)->format('%B') }}</small>
            </div>
            <div class="list-col md">
                <span class="title">{{ $followup->task->owner->display_name }}</span>
                <small class="subtitle">{{ $followup->task->getEntityTitle() }}</small>
            </div>
            <div class="separator {{ $followup->type->toClass() }}" data-tooltip="{{ $followup->type->toPersian() }}"></div>
            <div class="list-col lg">
                <p class="subtitle">{!! $followup->result !!}</p>
            </div>
        </div>
    </div>
</div>
