<form enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form" id="unitAssignmentConditionForm"
      action="{{ isset($notificationTemplate) ?
                    route('core.notificationTemplate.update', $notificationTemplate->id)
                    : route('core.notificationTemplate.store') }}">
    @csrf

    <div class="row align-items-center list-row-simple pb-3 m-0">
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>رویداد</label>
                <select name="event" id="event">
                    <option value="">انتخاب رویداد</option>
                    @foreach($events as $id => $name_fa)
                        <option
                            value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($notificationTemplate) && $notificationTemplate->event_id == $id) ||
                                                (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-lg-2 col-sm-4 col-12">
            <div class="input">
                <input type="number" name="count" value="{{ $notificationTemplate->count ?? null }}">
                <label>تعداد</label>
            </div>
        </div>
        <div class="col-lg-2 col-sm-4 col-12">
            <div class="input">
                <input type="number" name="priority" value="{{ $notificationTemplate->priority ?? null }}">
                <label>اولویت</label>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn-primary px-4">ذخیره</button>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
    </div>
</form>
