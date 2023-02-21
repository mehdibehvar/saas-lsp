<form enctype="multipart/form-data" method="post" data-after-success="refresh" data-jsc="ajax-form" id="giftUnlockConditionForm"
      action="{{ isset($giftUnlockCondition) ?
                    route('gamification.giftUnlockCondition.update', ['gift' => $gift->id, 'giftUnlockCondition' => $giftUnlockCondition->id])
                    : route('gamification.giftUnlockCondition.list', $gift->id) }}">
    @csrf

    <div class="row align-items-center list-row-simple pb-3 m-0">
        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>رویداد</label>
                <select name="event" id="event" data-jsc="ajax-request-onChange" data-after-success="replace" data-target="#giftUnlockConditionForm"
                        data-ajax='{"route":"{{ route('gamification.giftUnlockCondition.updateForm', ['gift' => $gift->id]) }}","_token":"{{ csrf_token() }}"}'>
                    <option value="">انتخاب رویداد</option>
                    @foreach($events as $id => $name_fa)
                        <option
                            value="{{ $id }}" {{ old('event') == $id ||
                                                (isset($giftUnlockCondition) && $giftUnlockCondition->event_id == $id) ||
                                                (isset($event) && $event->id == $id) ? 'selected' : '' }}>{{ $name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-lg-2 col-sm-4 col-12">
            <div class="input">
                <input type="text" name="title" value="{{ isset($giftUnlockCondition) ? ($giftUnlockCondition->title ?? null) : null }}">
                <label>عنوان</label>
            </div>
        </div>

        <div class="col-lg-4 col-sm-6 col-12">
            <div class="input-group">
                <label>اهدا به کدام کاربر</label>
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
                                        value="{{ $value }}" {{ isset($giftUnlockCondition->condition[$key]) && $giftUnlockCondition->condition[$key] == $value ? 'selected' : '' }}>{{ $text }}</option>
                                @endforeach
                            </select>
                        </div>
                    @else
                        <div class="input">
                            <input type="{{ $condition['input_type'] }}" name="{{ $key }}"
                                   value="{{ isset($giftUnlockCondition) ? ($giftUnlockCondition->condition[$key] ?? null) : null }}">
                            <label>{{ $condition['label'] }}</label>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif

        <div class="col-lg-2 col-sm-4 col-12">
            <div class="input">
                <input type="number" name="priority" value="{{ isset($giftUnlockCondition) ? ($giftUnlockCondition->priority ?? null) : null }}">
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
