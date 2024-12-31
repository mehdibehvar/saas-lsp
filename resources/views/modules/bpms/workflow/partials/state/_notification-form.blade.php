<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content row mt-4 messages"
      data-jsc="ajax-form" id="notificationConditionForm"
      action="{{ isset($eventNotifyConfig) ? safe_route('core.eventNotifyConfig.update', $eventNotifyConfig->id) : safe_route('core.eventNotifyConfig.store') }}">
    @csrf

    @isset($backUrl)
        <input type="hidden" name="backurl" value="{{ $backUrl }}">
    @endisset

    <input type="hidden" name="event" value="{{ $event->id }}">
    <input type="hidden" name="entity_type" value="{{ $state->getMorphClass() }}">
    <input type="hidden" name="entity_id" value="{{ $state->id }}">
    @php($uniqueId = create_unique_id())
    <input type="hidden" name="unique_id" value="{{ $uniqueId }}">

    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $eventNotifyConfig ?? null])

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>ارسال به کدام کاربر</label>
            <select name="user_id_column" id="user_id_column">
                <option value="">انتخاب کنید</option>
                @foreach($targetUsers as $column => $targetUserItem)
                    <option {{ isset($eventNotifyConfig) && $eventNotifyConfig->user_id_column == $column ? 'selected' : '' }}
                            value="{{ $column }}">{{ $targetUserItem->label }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>عنوان</label>
            <input type="text" name="title" value="{{ $eventNotifyConfig->title ?? '' }}">
        </div>
    </div>
    <x-notification-content-form :customVariableKeys="$customVariableKeys ?? null" :uniqueId="$uniqueId"
                                 :notification="null">
    </x-notification-content-form>

    <div class="col-lg-10 col-sm-8 col-12">
        <label>
            <input {{ !isset($eventNotifyConfig) || $eventNotifyConfig->is_active ? 'checked' : '' }}
                   class="switch" type="checkbox" name="is_active">
            <span>وضعیت فعال</span>
        </label>
    </div>
    <div class="col-lg-2 col-sm-4 col-12">
        <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
    </div>
</form>
