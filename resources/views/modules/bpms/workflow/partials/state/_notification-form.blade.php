<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content row mt-4 messages"
      data-jsc="ajax-form" id="notificationConditionForm"
      action="{{ isset($eventNotification) ? safe_route('core.eventNotification.update', $eventNotification->id) : safe_route('core.eventNotification.store') }}">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ safe_route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states']) }}">

    <input type="hidden" name="event" value="{{ $event->id }}">
    <input type="hidden" name="entity_type" value="{{ $state->getMorphClass() }}">
    <input type="hidden" name="entity_id" value="{{ $state->id }}">
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">

    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $eventNotification ?? null])

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>ارسال به کدام کاربر</label>
            <select name="user_id_column" id="user_id_column">
                <option value="">انتخاب کنید</option>
                @foreach($columns as $column => $comment)
                    <option {{ isset($eventNotification) && $eventNotification->user_id_column == $column ? 'selected' : '' }}
                            value="{{ $column }}">{{ ! empty($comment) ? $comment : $column }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>عنوان</label>
            <input type="text" name="title" value="{{ $eventNotification->title ?? '' }}">
        </div>
    </div>
    <x-notification-content-form :customVariableKeys="$customVariableKeys ?? null" :uniqueId="$uniqueId"
                                 :notification="$eventNotification->notification ?? null">
    </x-notification-content-form>

    <div class="col-lg-10 col-sm-8 col-12">
        <label>
            <input {{ !isset($eventNotification) || $eventNotification->is_active ? 'checked' : '' }}
                   class="switch" type="checkbox" name="is_active">
            <span>وضعیت فعال</span>
        </label>
    </div>
    <div class="col-lg-2 col-sm-4 col-12">
        <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
    </div>
</form>
