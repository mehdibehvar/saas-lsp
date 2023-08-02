<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div
                class="sticky-note sm bg-{{ $followup->success_probability ? $followup->success_probability->toClass() : '' }}">
                <span class="title fa-number">{{ verta($followup->created_at)->format('d') }}</span>
                <small class="subtitle">{{ verta($followup->created_at)->format('%B') }}</small>
            </div>
            <div class="list-col md">
                <span class="title">{{ $followup->task->owner->display_name }}</span>
                <small class="subtitle">{{ $followup->task->getEntityTitle() }}</small>
            </div>
            <div class="separator {{ $followup->type->toClass() }}"
                 data-tooltip="{{ $followup->type->toPersian() }}"></div>
            @if($followup->success_probability)
                <div class="list-col sm">
                    <div title="{{ $followup->success_probability->toPersian() }}" class="radio-image info"
                         style="background-image: url({{ $followup->success_probability->toImage() }}) !important;opacity: 1 !important;right: calc(50% - 15px);bottom: -20%;cursor: default;"></div>
                </div>
            @endif
            <div class="list-col xl">
                <p class="subtitle">{!! $followup->result !!}</p>
            </div>
        </div>
    </div>
</div>
