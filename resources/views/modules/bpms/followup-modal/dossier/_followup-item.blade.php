<div class="list-row grid {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3">
                <img class="avatar xxl ms-2" data-tooltip="{{ $followup->creator_name }}"
                     src="{{ $followup->creator_avatar }}">
            </div>
            <div class="list-col">
                <span class="title">{{ $followup->type->toPersian() }}
                    @if(!empty($followup->channel))
                        <span class="sm fs-12 text-secondary-70"> ({{ $followup->channel->toPersian() }})</span>
                    @endif
                </span>
                <div class="header gap-2">
                    <div class="workflow-states without-icon sm fs-12">
                        <span style="font-size: 10px;--theme: var(--primary-10);white-space: nowrap;overflow: hidden;max-width: 145px;justify-content: start;padding-right: 10px;">
                            {{ $followup->workflow_name }}
                        </span>
                        @if($followup->current_state)
                            <span style="white-space: nowrap;overflow: hidden;padding-right:10px;font-size:10px;--theme: {{ $followup->current_state->payload['color'] ?? '#eaeaea' }}">
                                {{ $followup->current_state->name_fa }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <div
                class="separator {{ $followup->type->isNotice() && $followup->channel ? $followup->channel->toIcon() : $followup->type->toClass() }}"></div>
            <div class="list-col lg">
                <p class="subtitle text-secondary-70">{{ $followup->task_entity_title }}</p>
                <p class="subtitle">{!! $followup->description !!}</p>
                @if(!empty($followup->task_changes_log))
                    <span class="cursor-pointer d-flex align-items-center text-primary-90 subtitle" data-jsc="footer.change-log">
                        <span>بیشتر ...</span>
                    </span>
                @elseif(!empty($followup->duplicated_request_data))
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
    @if(!empty($followup->task_changes_log))
        <div class="footer change-log pb-3" style="display: none;">
            <p class="fs-15" style="line-height:27px;">
                @foreach($followup->task_changes_log as $log)
                    مقدار
                    <span class='text-primary-70'>{{ $log['key'] }}</span>
                    از
                    <span class='text-danger-70'>{{ $log['old_value'] }}</span>
                    به
                    <span class='text-success-70'>{{ $log['new_value'] }}</span>
                    تغییر کرد.
                    <br />
                @endforeach
            </p>
        </div>
    @elseif(!empty($followup->duplicated_request_data))
        <div class="footer change-log pb-3" style="display: none;">
            <p class="fs-15" style="line-height:27px;">
                @foreach($followup->duplicated_request_data as $data)
                    <span class='text-primary-70'>{{ $data['key'] }}</span>
                    :
                    <span class='text-danger-70'>{{ $data['value'] }}</span>
                    <br />
                @endforeach
            </p>
        </div>
    @endif
</div>
