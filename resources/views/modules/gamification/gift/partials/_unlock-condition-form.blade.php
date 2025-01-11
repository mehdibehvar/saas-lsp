<form enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($giftUnlockCondition) ?
                    safe_route('gamification.giftUnlockCondition.update', ['gift' => $gift->id, 'giftUnlockCondition' => $giftUnlockCondition->id])
                    : safe_route('gamification.giftUnlockCondition.list', $gift->id) }}">
    @csrf

    <div class="row align-items-center list-row-simple pb-3 m-0">
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>رویداد</label>
                <select name="event" id="event" data-jsc="ajax-request-onChange" class="select2"
                        data-after-success="replace" data-target="#giftUnlockConditionForm"
                        data-ajax_request='{"route":"{{ safe_route('gamification.giftUnlockCondition.updateForm', ['gift' => $gift->id]) }}"}'>
                    <option value="">انتخاب رویداد</option>
                    @foreach($events as $id => $name_fa)
                        <option value="{{ $id }}" {{ old('event') == $id ||
                                                    (isset($giftUnlockCondition) && $giftUnlockCondition->event_id == $id) ||
                                                    (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>اهدا به کدام کاربر</label>
                <select name="user_id_column" id="user_id_column">
                    <option value="">انتخاب کنید</option>
                    @isset($targetUsers)
                        @foreach($targetUsers as $column => $targetUserItem)
                            <option
                                value="{{ $column }}" {{ isset($giftUnlockCondition) && $column == $giftUnlockCondition->user_id_column ? 'selected' : '' }}>{{  $targetUserItem->label  }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
        </div>

        @if(isset($conditions))
            @include('components.event-conditions', ['conditions' => $conditions, 'entity' => $giftUnlockCondition ?? null])
        @endif

        <div class="col-lg-2 col-sm-4 col-12">
            <div class="input">
                <input type="number" name="priority" value="{{ $giftUnlockCondition->priority ?? null }}">
                <label>اولویت</label>
            </div>
        </div>

        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input">
                <input type="text" name="title" value="{{ $giftUnlockCondition->title ?? null }}">
                <label>عنوان</label>
            </div>
        </div>

        <div class="col-lg-4 col-sm-6 col-12">
            <input type="text" name="expired_at" class="datepicker sm pdp-el"
                   placeholder="تاریخ انقضا" value="{{ isset($giftUnlockCondition->expires_at) ? $giftUnlockCondition->expires_at->format('Y-m-d') : null }}">
        </div>

        <div class="col-12">
            <button type="submit" class="btn-primary px-4">ذخیره</button>
        </div>
    </div>
</form>
<script type="module">
    $(".datepicker").persianDatepicker({
        formatDate: "YYYY-0M-0D",
        cellWidth: 40,
        cellHeight: 40,
        fontSize: 16,
        showGregorianDate: 1
    });
</script>
