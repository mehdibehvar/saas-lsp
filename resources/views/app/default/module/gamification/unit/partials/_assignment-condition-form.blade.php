<div class="row align-items-center list-row-simple pb-3 m-0">
    <div class="col-lg-4 col-sm-6 col-12">
        <div class="input-group">
            <label>رویداد</label>
            <select name="event" id="event">
                <option
                    value="id" {{ old('event') == 'test' || (! isset($unitAssignmentCondition)
                                                            || ! $unitAssignmentCondition->event == 'test')  ? 'selected' : '' }}>test</option>
                <option
                    value="user_id" {{ old('event') == 'test32' || (isset($unitAssignmentCondition)
                                                                && $unitAssignmentCondition->event == 'test32')  ? 'selected' : '' }}>test32</option>
            </select>
        </div>
    </div>
    <div class="col-lg-4 col-sm-6 col-12">
        <div class="input-group">
            <label>ستون id کاربر</label>
            <select name="user_id_column" id="user_id_column">
                <option
                    value="id" {{ old('user_id_column') == 'id' || (! isset($unitAssignmentCondition)
                                                            || ! $unitAssignmentCondition->user_id_column == 'id')  ? 'selected' : '' }}>id</option>
                <option
                    value="user_id" {{ old('user_id_column') == 'user_id' || (isset($unitAssignmentCondition)
                                                                && $unitAssignmentCondition->user_id_column == 'user_id')  ? 'selected' : '' }}>user_id</option>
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
