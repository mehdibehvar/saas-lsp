<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3">
                <img class="avatar xxl ms-2" data-tooltip="{{ $followup->creator->display_name ?? 'سیستم' }}"
                     src="{{ $followup->creator->avatar_url ?? asset('img/7l-robot-light.png') }}">
            </div>
            <div class="list-col md">
                    <span class="title">{{ $followup->type->toPersian() }}
                        @isset($followup->payload['channels'])
                            <span> ({{ $followup->payload['channels'][0] }})</span>
                        @endisset
                    </span>
                <small class="subtitle">{{ $followup->task->getEntityTitle() }}</small>
            </div>
            <div
                class="separator {{ $followup->type->isNotice() && $followup->channel ? $followup->channel->toIcon() : $followup->type->toClass() }}"></div>
            <div class="list-col xl">
                <p class="subtitle">{!! $followup->description() !!}</p>
                @if($followup->type->isTaskChanges())
                    <span class="cursor-pointer d-flex align-items-center text-primary-70" data-jsc="footer.change-log">
                        <i class="si-info ms-2"></i>
                        <span>مشاهده جزییات</span>
                    </span>
                @endif
            </div>
        </div>
        <span class="sm subtitle fa-number" data-tooltip="{{ nice_date($followup->created_at) }}">
            {{ nice_remaining_time($followup->created_at) }}
        </span>
        @if($followup->success_probability)
            <div data-tooltip="{{ $followup->success_probability->toPersian() }}" class="radio-image info"
                 style="background-image: url({{ $followup->success_probability->toImage() }}) !important;opacity: 1 !important;right: calc(50% - 15px);bottom: -20%;cursor: default;"></div>
        @else
            <i class="si-minus-circle text-secondary-15" style="font-size: 36px" data-tooltip="تعیین نشده"></i>
        @endif
    </div>
    @if($followup->type->isTaskChanges())
        <div class="footer change-log pb-0" style="display: none;">
            <pre style="unicode-bidi: unset;line-height:14px"><code
                    style="unicode-bidi: unset;">{!! $followup->taskChangesLog() !!}</code></pre>
        </div>
    @endif
</div>
