<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content"
      data-jsc="ajax-form" id="notificationConditionForm" action="{{ isset($notificationMessage) ?
                    route('core.notificationMessage.update', $notificationMessage->id)
                    : route('core.notificationMessage.store') }}">
    @csrf
    <input type="hidden" name="backurl" value="{{ route('core.notificationMessage.list') }}">

    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-11 col-lg-8">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-lg-4 col-12">
                    <div class="input-group">
                        <label>رویداد</label>
                        <select name="event" id="event" data-jsc="ajax-request-onChange" class="select2"
                                data-after-success="replace" data-target="#notificationConditionForm"
                                data-ajax_request='{"route":"{{ route('core.notificationMessage.updateForm') }}"}'>
                            <option value="">انتخاب رویداد</option>
                            @foreach($events as $id => $name_fa)
                                <option
                                    value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($notificationMessage) && $notificationMessage->event_id == $id) ||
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
                                        value="{{ $column }}" {{ isset($notificationMessage) && $column == $notificationMessage->user_id_column ? 'selected' : '' }}>{{ ! empty($comment) ? $comment : $column }}</option>
                                @endforeach
                            @endisset
                        </select>
                    </div>
                </div>

                @if(isset($conditions))
                    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $notificationMessage ?? null])
                @endif

                <div class="col-12 mt-4">
                    <div class="input-group">
                        <label>عنوان</label>
                        <input type="text" name="title" value="{{ $notificationMessage->title ?? null }}">
                    </div>
                </div>

                @include('Component::_notification-global-section-form')

                <div class="col-lg-10 col-sm-8 col-12">
                    <label>
                        <input class="switch"
                               {{ isset($notificationMessage) && $notificationMessage->is_active ? 'checked' : '' }} type="checkbox"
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
