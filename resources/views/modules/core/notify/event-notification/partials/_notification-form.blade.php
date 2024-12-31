<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($eventNotifyConfig) ?
                    safe_route('core.eventNotifyConfig.update', $eventNotifyConfig->id)
                    : safe_route('core.eventNotifyConfig.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('core.eventNotifyConfig.list') }}">

    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center messages">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>رویداد</label>
                        <select name="event" id="event" data-jsc="ajax-request-onChange" class="select2"
                                data-after-success="closure"
                                data-fn="updateNotificationContent"
                                data-target="#notificationConditionForm"
                                data-ajax_request='{"route":"{{ safe_route('core.eventNotifyConfig.updateForm') }}"}'>
                            <option value="">انتخاب رویداد</option>
                            @foreach($events as $id => $name_fa)
                                <option
                                    value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($eventNotifyConfig) && $eventNotifyConfig->event_id == $id) ||
                                                (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>ارسال به کدام کاربر</label>
                        <select name="user_id_column" id="user_id_column">
                            <option value="">انتخاب کنید</option>
                            @isset($targetUsers)
                                @foreach($targetUsers as $column => $targetUserItem)
                                    <option
                                        value="{{ $column }}" {{ isset($eventNotifyConfig) && $column == $eventNotifyConfig->user_id_column ? 'selected' : '' }}>{{ $targetUserItem->label }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                @if(isset($conditions))
                    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $eventNotifyConfig ?? null])
                @endif

                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $eventNotifyConfig->title ?? null }}">
                    </div>
                </div>

                <x-notification-content-form :customVariableKeys="$customVariableKeys ?? null"
                                             :notification="$eventNotifyConfig ?? null">
                </x-notification-content-form>

                <div class="col-lg-10 col-sm-8 col-12">
                    <label>
                        <input class="switch"
                               {{ isset($eventNotifyConfig) && $eventNotifyConfig->is_active ? 'checked' : '' }} type="checkbox"
                               name="is_active">
                        وضعیت فعال
                    </label>
                </div>
                <div class="col-lg-2 col-sm-4 col-12">
                    <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</form>
