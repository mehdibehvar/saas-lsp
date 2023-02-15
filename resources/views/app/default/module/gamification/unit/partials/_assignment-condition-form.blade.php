<div class="row align-items-center list-row-simple pb-3 m-0">
    <div class="col-lg-4 col-sm-6 col-12">
        <div class="input-group">
            <label>رویداد</label>
            <select name="event" id="event" data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#user_id_column"
                    data-ajax='{"route":"{{ route('gamification.unitAssignmentCondition.updateUserIdColumn', $unit->id) }}","_token":"{{ csrf_token() }}"}'>
                <option value="">انتخاب رویداد</option>
                @foreach($events as $id => $name_fa)
                    <option
                        value="{{ $id }}" {{ old('event') == $id || (isset($unitAssignmentCondition)
                                                            && $unitAssignmentCondition->event_id == $id)  ? 'selected' : '' }}>{{ $name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-sm-6 col-12">
        <div class="input-group">
            <label>ستون id کاربر</label>
            <select name="user_id_column" id="user_id_column">
                <option value="">انتخاب کنید</option>
            </select>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6 col-12">
        <div class="input">
            <input type="number" name="count" value="{{ $unitAssignmentCondition->count ?? '' }}">
            <label>تعداد</label>
        </div>
    </div>
    <div class="col-lg-1 col-sm-6 col-12">
        <button type="submit" class="btn-primary w-100">ذخیره</button>
    </div>
    <div class="col-12">
        <div class="ajax-response"></div>
    </div>
</div>
