<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($eventNotification) ?
                    safe_route('core.eventNotification.update', $eventNotification->id)
                    : safe_route('core.eventNotification.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ safe_route('core.eventNotification.list') }}">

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
                                data-ajax_request='{"route":"{{ safe_route('core.eventNotification.updateForm') }}"}'>
                            <option value="">انتخاب رویداد</option>
                            @foreach($events as $id => $name_fa)
                                <option
                                    value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($eventNotification) && $eventNotification->event_id == $id) ||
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
                            @isset($columns)
                                @foreach($columns as $column => $comment)
                                    <option
                                        value="{{ $column }}" {{ isset($eventNotification) && $column == $eventNotification->user_id_column ? 'selected' : '' }}>{{ ! empty($comment) ? $comment : $column }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                @if(isset($conditions))
                    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $eventNotification ?? null])
                @endif

                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $eventNotification->notification->title ?? null }}">
                    </div>
                </div>

                <x-notification-content-form :customVariableKeys="$customVariableKeys ?? null"
                                             :notification="$eventNotification->notification ?? null">
                </x-notification-content-form>

                <div class="col-lg-10 col-sm-8 col-12">
                    <label>
                        <input class="switch"
                               {{ isset($eventNotification) && $eventNotification->is_active ? 'checked' : '' }} type="checkbox"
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
