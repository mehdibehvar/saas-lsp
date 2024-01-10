<form enctype="multipart/form-data" method="post" data-after-success="refresh" class="content row mt-4"
      data-jsc="ajax-form" id="notificationConditionForm"
      action="{{ isset($notification) ? route('core.notificationMessage.update', $notification->id) : route('core.notificationMessage.store') }}">
    @csrf
    <input type="hidden" name="backurl"
           value="{{ route('bpms.workflow.edit', ['workflow' => $workflow->id, 'tab' => 'states']) }}">

    <input type="hidden" name="event" value="{{ $event->id }}">
    <input type="hidden" name="entity_type" value="{{ $state->getMorphClass() }}">
    <input type="hidden" name="entity_id" value="{{ $state->id }}">

    @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $notification ?? null])

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>ارسال به کدام کاربر</label>
            <select name="user_id_column" id="user_id_column">
                <option value="">انتخاب کنید</option>
                @foreach($columns as $column => $comment)
                    <option {{ isset($notification) && $notification->user_id_column == $column ? 'selected' : '' }}
                            value="{{ $column }}">{{ ! empty($comment) ? $comment : $column }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="col-lg-6 col-12">
        <div class="input-group">
            <label>عنوان</label>
            <input type="text" name="title" value="{{ $notification->title ?? '' }}">
        </div>
    </div>

    @include(
        'modules.core.notification.partials._notification-global-section-form',
         ['notificationMessage' => $notification ?? null]
    )

    <div class="col-lg-10 col-sm-8 col-12">
        <label>
            <input {{ !isset($notification) || $notification->is_active ? 'checked' : '' }}
                   class="switch" type="checkbox" name="is_active">
            <span>وضعیت فعال</span>
        </label>
    </div>
    <div class="col-lg-2 col-sm-4 col-12">
        <button type="submit" class="btn-primary px-4 w-100">ذخیره</button>
    </div>
</form>
