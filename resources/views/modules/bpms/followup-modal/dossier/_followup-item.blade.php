<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3">
                <img class="avatar xxl ms-2" data-tooltip="{{ $followup->creator->display_name ?? 'سیستم' }}"
                     src="{{ $followup->creator->avatar_url ?? Vite::asset('resources/assets/img/7l-robot-light.png') }}">
            </div>
            <div class="list-col">
                    <span class="title">{{ $followup->type->toPersian() }}
                        @isset($followup->payload['channels'])
                            <span> ({{ $followup->payload['channels'][0] }})</span>
                        @endisset
                    </span>
                <div class="header gap-2">
                    <div class="workflow-states without-icon sm fs-12">
                        <span style="font-size: 10px;--theme: var(--primary-10);white-space: nowrap;overflow: hidden;max-width: 145px;justify-content: start;padding-right: 10px;">
                            {{ $followup->task->workflow->name_fa }}
                        </span>
                        @if($followup->currentState)
                            <span style="white-space: nowrap;overflow: hidden;padding-right:10px;font-size:10px;--theme: {{ $followup->currentState->payload['color'] ?? '#eaeaea' }}">
                                {{ $followup->currentState->name_fa }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div
                class="separator {{ $followup->type->isNotice() && $followup->channel ? $followup->channel->toIcon() : $followup->type->toClass() }}"></div>
            <div class="list-col lg">
                <p class="subtitle text-secondary-70">{{ $followup->task->getEntityTitle() }}</p>
                <p class="subtitle">{!! $followup->description() !!}</p>
                @if($followup->type->isTaskChanges())
                    <span class="cursor-pointer d-flex align-items-center text-primary-90 subtitle" data-jsc="footer.change-log">
                        <span>بیشتر ...</span>
                    </span>
                @endif
            </div>
        </div>
        <div class="sm list-col" data-tooltip="{{ nice_remaining_time($followup->created_at) }}">
            <p class="subtitle fa-number">{{ nice_date($followup->created_at) }}</p>
            <p class="subtitle fa-number">ساعت {{ nice_date($followup->created_at, 'h:i') }}</p>
        </div>
        @if($followup->success_probability)
            <div data-tooltip="{{ $followup->success_probability->toPersian() }}" class="radio-image info"
                 style="background-image: url({{ $followup->success_probability->toImage() }}) !important;opacity: 1 !important;"></div>
        @else
            <i class="si-minus-circle text-secondary-15" style="font-size: 36px" data-tooltip="تعیین نشده"></i>
        @endif
    </div>
    @if($followup->type->isTaskChanges())
        <div class="footer change-log pb-3" style="display: none;">
            <p class="fs-15" style="line-height:27px;">{!! $followup->taskChangesLog() !!}</p>
        </div>
    @endif
</div>
