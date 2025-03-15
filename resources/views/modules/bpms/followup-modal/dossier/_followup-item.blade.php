<div class="list-row grid sm {{ isset($notRelatedToTheTask) ? 'other-task d-none' : '' }}">
    <div class="content">
        <div class="scrollable">
            <div class="avatar-info xl me-0 ms-3 d-flex flex-column">
                @if($followup->type->isRefer())
                    <img class="avatar xxl ms-2" data-tooltip="ارجاع دهنده: {{ $followup->creator_name }}"
                         src="{{ $followup->creator_avatar }}" style="opacity: 0.5">
                    <img class="avatar xxl ms-2" data-tooltip="گیرنده: {{ $followup->refer_name }}"
                         src="{{ $followup->refer_avatar }}" style="margin-top:-15px;z-index:99">
                @else
                    <img class="avatar xxl ms-2" data-tooltip="{{ $followup->creator_name }}"
                         src="{{ $followup->creator_avatar }}" style="opacity: 0.5">
                @endif
            </div>
            <div class="list-col">
                <span class="title">{{ $followup->type->toPersian() }}
                    @if(!empty($followup->channel))
                        <span class="subtitle text-secondary-70"> ({{ $followup->channel->toPersian() }})</span>
                    @endif
                </span>
                <div class="workflow-states without-icon xs">
                    <span style="--theme: var(--primary-10);">
                        {{ $followup->workflow_name }}
                    </span>
                    @if($followup->current_state)
                        <span style="--theme: {{ $followup->current_state->payload['color'] ?? '#eaeaea' }}">
                            {{ $followup->current_state->name_fa }}
                        </span>
                    @endif
                </div>
            </div>
            <div
                class="separator {{ $followup->type->isNotice() && $followup->channel ? $followup->channel->toIcon() : $followup->type->toClass() }}">
            </div>
            <div class="list-col lg">
                <p class="subtitle text-secondary-70">{{ $followup->task_entity_title }}</p>
                <p class="subtitle d-inline">{!! $followup->description !!}
                    @if(!empty($followup->task_changes_log))
                        <button class="xs me-1 py-0 px-2" data-jsc="footer.change-log">بیشتر ...</button>
                    @elseif(!empty($followup->duplicated_request_data))
                        <button class="xs me-1 py-0 px-2" data-jsc="footer.change-log">بیشتر ...</button>
                    @endif
                </p>

            </div>
        </div>
        <div class="sm list-col" data-tooltip="{{ nice_remaining_time($followup->created_at) }}">
            <p class="subtitle fa-number">{{ nice_date($followup->created_at) }}</p>
            <p class="subtitle fa-number">ساعت {{ nice_date($followup->created_at, 'h:i') }}</p>
        </div>
        @if($followup->success_probability)
            <div data-tooltip="{{ $followup->success_probability->toPersian() }}" class="radio-image"
                style="background-image: url({{ $followup->success_probability->toImage() }}) !important;opacity: 1 !important;">
            </div>
        @else
            <i class="si-minus-circle text-secondary-15" style="font-size: 36px" data-tooltip="تعیین نشده"></i>
        @endif
    </div>
    @if(!empty($followup->task_changes_log))
        <div class="footer change-log pb-3">
            <div class="card-inline">
                <div class="row g-half">
                    @foreach($followup->task_changes_log as $log)
                        <div class="col-12">
                            <label class="d-block">
                                مقدار
                                <span class='text-primary-70'>{{ $log['key'] }}</span>
                                از
                                <span class='text-danger-70'>{{ $log['old_value'] }}</span>
                                به
                                <span class='text-success-70'>{{ $log['new_value'] }}</span>
                                تغییر کرد.
                                <br />
                            </label>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @elseif(!empty($followup->duplicated_request_data))
        <div class="footer change-log pb-3">
            <div class="card-inline">
                <div class="row g-half">
                    @foreach($followup->duplicated_request_data as $data)
                        <div class="col-12">
                            <label class="fw-700">{{ $data['key'] }}: </label>
                            <span>{!! $data['value'] !!}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    @endif
</div>
