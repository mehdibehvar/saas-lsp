<div class="nestable">
    <div class="list-row sm grid">
        <div class="content {{ $state->eventNotifyConfigs->count() > 0 || $state->autoActions->count() > 0 ? 'nestable-collapse-toggle' : '' }}">
            <div class="scrollable">
                <div class="list-col lg">
                    <span class="title fw-700">{{ $state->name_fa }}</span>
                    <span class="subtitle">{{ $state->name_en }}</span>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col sm fs-13 {{ $state->position->textColor() }}">{{ $state->position->toPersian() }}</div>
            </div>

            <label class="btn btn-rounded  sm ms-2">
                <input type="checkbox" name="is_active" data-jsc="ajax-request-onChange"
                       data-ajax='{"route":"{{ safe_route('bpms.state.toggle', ['workflow' => $workflow->id, 'state' => $state->id]) }}"}'
                       data-after-success="refresh" {{ $state->is_active ? 'checked' : '' }}>
                <span>فعال</span>
            </label>
            @if($state->eventNotifyConfigs->count() > 0 || $state->autoActions->count() > 0)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle"></button>
            @endif
            <span data-jsc="footer.action-form" class="row-icon btn-circle sm si-clock-plus"
                  data-tooltip="افزودن  اقدامات اتوماتیک"></span>
            <span data-jsc="footer.notification-form" data-tooltip="افزودن اطلاعیه"
                  class="row-icon btn-circle sm si-comment-plus"></span>
            <span data-jsc="footer.edit-form" data-tooltip="ویرایش" class="row-icon btn-circle sm si-edit-3"></span>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ safe_route('bpms.state.delete', ['workflow' => $workflow->id, 'state' => $state->id]) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

        <div class="footer edit-form">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش فرایند</h4>
                @relativeInclude('_state-form')
            </div>
        </div>

        <div class="footer notification-form">
            <div class="mt-3">
                <h4>اطلاعیه ورود به مرحله</h4>
                @relativeInclude('_notification-form', ['backUrl' => safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states'])])
            </div>
        </div>

        <div class="footer action-form">
            <div class="mt-3">
                <h4>شرط ورود به این مرحله</h4>
                @relativeInclude('_action-form')
            </div>
        </div>

    </div>

    @if($state->eventNotifyConfigs->count() > 0)
        @foreach($state->eventNotifyConfigs as $eventNotifyConfig)
            @relativeInclude('_notification-item')
        @endforeach
    @endif

    @if($state->autoActions->count() > 0)
        @foreach($state->autoActions as $autoAction)
            @relativeInclude('_action-item')
        @endforeach
    @endif

</div>
