<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col lg">
                    <div class="d-flex">
                        <span class="text-primary ms-2">شرط ورود:</span><span>{{ $autoAction->event->name_fa }}</span>
                    </div>
                </div>
                <div class="list-col full">
                    {{ implode(', ', $autoAction->getPersianTargetActions()) }}
                </div>
            </div>

            @if($autoAction->condition)
                <span data-jsc="footer.conditions" class="row-icon btn-circle sm si-dialpad" data-tooltip="شرایط"></span>
            @endif
            <span data-jsc="footer.edit-action" class="row-icon btn-circle sm si-edit-3"></span>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('core.action.delete', ['state' => $state->id, 'action' => $autoAction->id]) }}","backurl":"{{ safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states']) }}","header":"حذف نوتیفیکیشن","message":"آیا قصد دارید این اقدام را حذف کنید؟","btn":"حذف"}'></a>
        </div>

        @if($autoAction->condition)
            <div class="footer conditions">
                <div class="mt-3">
                    <h4 class="mb-3">شرایط</h4>
                    @foreach($autoAction->condition as $conditionKey => $conditionValue)
                        <p class="mb-2">{{ "$conditionKey:$conditionValue" }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        @php
            $actionConditions = \App\Core\General\Services\BusinessEvent\ActionConditions::getEventConditions($autoAction->event);
        @endphp
        <div class="footer edit-action">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش اقدام اتوماتیک</h4>
                @relativeInclude('_action-form', ['conditions' => $actionConditions, 'autoAction' => $autoAction])
            </div>
        </div>

    </div>
</div>
