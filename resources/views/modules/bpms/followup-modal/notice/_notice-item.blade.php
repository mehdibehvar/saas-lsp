<div class="list-row icon-sm">
    <div class="content">
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3">
                <img class="avatar xxl ms-2" data-tooltip="{{ $notice->creator->display_name ?? 'سیستم' }}"
                     src="{{ $notice->creator->avatar_url ?? Vite::asset('resources/assets/img/7l-robot-light.png') }}">
            </div>
            <div class="list-col">
                <div class="title">توسط: {{ $notice->creator->display_name }}</div>
                <div class="header gap-2">
                    <div class="workflow-states without-icon sm fs-12">
                        <span
                            style="font-size: 10px;--theme: var(--primary-10);white-space: nowrap;overflow: hidden;max-width: 145px;justify-content: start;padding-right: 10px;">
                            {{ $notice->task->workflow->name_fa }}
                        </span>
                        <span
                            style="white-space: nowrap;overflow: hidden;padding-right:10px;font-size:10px;--theme: {{ $followup->currentState->payload['color'] ?? '#eaeaea' }}">
                            {{ $notice->currentState->name_fa }}
                        </span>
                    </div>
                </div>
            </div>
            <div  class="separator">
                <i class="{{ $notice->channel?->toIcon() ?? 'si-comment-text-r' }}"
                   data-tooltip="{{ $notice->channel?->toPersian() ?? '' }}"></i>
            </div>
            <div class="list-col lg">
                <p class="subtitle">{{ $notice->payload['content'] ?? null }}</p>
            </div>
            <div data-tooltip="{{ nice_remaining_time($notice->created_at) }}"
                 class="list-col sm subtitle">{{ nice_date($notice->created_at, '%d %B Y h:i') }}</div>
        </div>
    </div>
</div>
