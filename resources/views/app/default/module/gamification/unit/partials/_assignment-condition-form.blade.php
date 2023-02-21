<form enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form" id="unitAssignmentConditionForm"
      action="{{ isset($unitAssignmentCondition) ?
                    route('gamification.unitAssignmentCondition.update', ['unit' => $unit->id, 'unitAssignmentCondition' => $unitAssignmentCondition->id])
                    : route('gamification.unitAssignmentCondition.list', $unit->id) }}">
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

        @if(! isset($conditions['antiAction']))
            <div class="col-lg-4 col-sm-6 col-12">
                <div class="input-group">
                    <label>اختصاص به کدام کاربر</label>
                    <select name="user_id_column" id="user_id_column">
                        <option value="">انتخاب کنید</option>
                        @isset($columns)
                            @foreach($columns as $column => $comment)
                                <option
                                    value="{{ $column }}" {{ isset($unitAssignmentCondition) && $column == $unitAssignmentCondition->user_id_column ? 'selected' : '' }}>{{ ! empty($comment) ? $comment : $column }}</option>
                            @endforeach
                        @endisset
                    </select>
                </div>
            </div>
        @endif

        @if(isset($conditions))
            @foreach($conditions as $key => $condition)
                @if(! isset($condition['input_type']))
                    @continue
                @endif
                <div class="col-lg-4 col-sm-6 col-12">
                    @if($condition['input_type'] == 'select')
                        <div class="input-group">
                            <label for="{{ $key }}">{{ $condition['label'] }}</label>
                            <select name="{{ $key }}" id="{{ $key }}">
                                <option value="">انتخاب کنید</option>
                                @foreach($condition['choices'] as $value => $text)
                                    <option
                                        value="{{ $value }}" {{ isset($unitAssignmentCondition->condition[$key]) && $unitAssignmentCondition->condition[$key] == $value ? 'selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="input">
                            <input type="{{ $condition['input_type'] }}" name="{{ $key }}"
                                   value="{{ isset($unitAssignmentCondition) ? ($unitAssignmentCondition->condition[$key] ?? null) : null }}">
                            <label>{{ $condition['label'] }}</label>
                        </div>
                    @endif
                </div>
            @endforeach
            @if(isset($conditions['antiAction']))
                <div class="col-12">
                    <p>{{ $conditions['label'] }}</p>
                </div>
            @endif
        @endif

        @if(! isset($conditions['antiAction']))
            <div class="col-lg-2 col-sm-4 col-12">
                <div class="input">
                    <input type="number" name="count" value="{{ isset($unitAssignmentCondition) ? ($unitAssignmentCondition->count ?? null) : null }}">
                    <label>تعداد</label>
                </div>
            </div>
            <div class="col-lg-2 col-sm-4 col-12">
                <div class="input">
                    <input type="number" name="priority" value="{{ isset($unitAssignmentCondition) ? ($unitAssignmentCondition->priority ?? null) : null }}">
                    <label>اولویت</label>
                </div>
            </div>
        @endif

        <div class="col-12">
            <button type="submit" class="btn-primary px-4">ذخیره</button>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
    </div>
</form>
