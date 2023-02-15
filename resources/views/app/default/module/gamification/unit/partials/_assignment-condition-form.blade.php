<form enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form" id="unitAssignmentConditionForm"
      action="{{ route('gamification.unitAssignmentCondition.list', $unit->id) }}">
    @csrf

    <div class="row align-items-center list-row-simple pb-3 m-0">
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>رویداد</label>
                <select name="event" id="event" data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#unitAssignmentConditionForm"
                        data-ajax='{"route":"{{ route('gamification.unitAssignmentCondition.updateForm', ['unit' => $unit->id]) }}","_token":"{{ csrf_token() }}"}'>
                    <option value="">انتخاب رویداد</option>
                    @foreach($events as $id => $name_fa)
                        <option
                            value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($unitAssignmentCondition) && $unitAssignmentCondition->event_id == $id) ||
                                                (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>ستون id کاربر</label>
                <select name="user_id_column" id="user_id_column">
                    <option value="">انتخاب کنید</option>
                    @isset($properties)
                        @foreach($properties as $property)
                            <option value="{{ $property }}">{{ $property }}</option>
                        @endforeach
                    @endisset
                </select>
            </div>
        </div>

        @isset($conditions)
            @foreach($conditions as $key => $condition)
                <div class="col-lg-4 col-sm-6 col-12">
                    @if($condition['input_type'] == 'select')
                        <div class="input-group">
                            <label for="{{ $key }}">{{ $condition['label'] }}</label>
                            <select name="{{ $key }}" id="{{ $key }}">
                                <option value="">انتخاب کنید</option>
                                @foreach($condition['choices'] as $key => $value)
                                    <option value="{{ $key }}">{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="input">
                            <input type="{{ $condition['input_type'] }}" name="{{ $key }}" value="">
                            <label>{{ $condition['label'] }}</label>
                        </div>
                    @endif
                </div>
            @endforeach
        @endisset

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
</form>
