<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content row mt-4"
      data-jsc="ajax-form" id="autoActionForm"
      action="{{ isset($autoAction) ? safe_route('core.action.update', ['action' => $autoAction->id]) : safe_route('core.action.store') }}">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states']) }}">

    <input type="hidden" name="entity_type" value="{{ $state->getMorphClass() }}">
    <input type="hidden" name="entity_id" value="{{ $state->id }}">

    <div class="col-lg-8 col-12">
        <div class="input-group">
            <label>در صورتی که این اتفاق افتاد</label>
            <select name="event" id="event" class="select2" data-jsc="ajax-request-onChange"
                    data-after-success="replace" data-target="#autoActionForm"
                    data-ajax_request='{"route":"{{ safe_route('bpms.state.action.updateForm', $state->id) }}"}'>
                @foreach($workflowStateEvents as $id => $name)
                    <option {{ (isset($autoAction) && $autoAction->event_id == $id) || (isset($event) && $event->id == $id) ? 'selected' : '' }}
                        value="{{ $id }}">{{ $name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $autoAction ?? null])

    @if($state->position->isStart())
        <div class="col-12">
            <label>
                <input type="checkbox" name="target_actions[]" value="create_task"
                    {{ isset($autoAction) && in_array('create_task', $autoAction->target_actions ?? []) ? 'checked' : '' }}>
                <span>یک تسک از این فرایند ایجاد شود</span>
            </label>
        </div>
    @endif

    <div class="col-12">
        <label>
            <input type="checkbox" name="target_actions[]" value="change_state_task"
                {{ isset($autoAction) && in_array('change_state_task', $autoAction->target_actions ?? []) ? 'checked' : '' }}>
            <span>تسک به این مرحله انتقال یابد.</span>
        </label>
    </div>

    <p class="alert bg-warning">نکته: تسک نمی تواند به مرحله قبل برگردد.</p>

    <div class="col-12">
        <button type="submit" class="btn-primary px-4">ذخیره</button>
    </div>
</form>
