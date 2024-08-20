<form action="{{ isset($state)
                ? safe_route('bpms.state.update', ['workflow' => $workflow->id, 'state' => $state->id])
                : safe_route('bpms.state.store', $workflow->id) }}"
      method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="row">
        <div class="col-sm-5 col-12">
            <div class="input-group">
                <label>عنوان فارسی</label>
                <input type="text" name="name_fa" value="{{ $state->name_fa ?? '' }}">
            </div>
        </div>

        <div class="col-sm-5 col-12">
            <div class="input-group">
                <label>عنوان انگلیسی</label>
                <input type="text" name="name_en" class="ltr" value="{{ $state->name_en ?? '' }}">
            </div>
        </div>

        <div class="col-sm-2 col-12">
            <div class="input-group">
                <label style="min-width: auto">ترتیب نمایش</label>
                <input type="number" name="order" class="ltr" value="{{ $state->order ?? '' }}">
            </div>
        </div>

        <div class="col-md-9 col-12">
            <div class="input-group">
                <label class="">انتخاب رنگ</label>
                <div class="d-flex gap-2 align-items-center">
                    @foreach([
                        'rgb(255, 255, 255)',
                        'rgb(233, 233, 233)',
                        'rgb(238,205,235)',
                        'rgb(224,205,238)',
                        'rgb(209,205,238)',
                        'rgb(205,224,238)',
                        'rgb(205,224,238)',
                        'rgb(226,238,205)',
                        'rgb(205,238,222)',
                        'rgb(205,238,232)',
                        'rgb(241,241,202)',
                        'rgb(238,227,205)',
                        'rgb(238,207,205)',
                        'rgb(241, 188, 188)',
                    ] as $color)
                        <input type="radio" name="color" class="color-check" value="{{ $color }}" style="--bg: {{ $color }}"
                            {{ ($state->payload['color'] ?? '') == $color ? 'checked' : '' }}>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-3 col-12">
            <div class="input-group">
                <label>موقعیت</label>
                <select name="position" class="select2">
                    @foreach(\App\Core\BPMS\Enums\StatePosition::cases() as $case)
                        <option {{ isset($state) && $state->position == $case ? 'selected' : '' }}
                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-md-4 col-12">
            <div class="input-group">
                <label>حداکثر زمان انجام (ساعت)</label>
                <input type="number" class="ltr" name="max_duration"
                       value="{{ isset($state->max_duration) ? $state->max_duration / 3600 : 0 }}">
            </div>
        </div>

        <div class="col-md-8 col-12">
            <div class="input-group row">
                <label class="col-2">اقدام خودکار</label>
                <select class="col-3" name="delayed_action_type">
                    <option value="">غیرفعال</option>
                    @foreach($delayedActionTypes as $type)
                        <option {{ isset($state) && $state->delayed_action_type == $type ? 'selected' : '' }}
                                value="{{ $type->value }}">{{ $type->toPersian() }}</option>
                    @endforeach
                </select>
                <label class="col-2">پس از</label>
                <input class="col-2" type="number" name="max_delayed_in_hour"
                       value="{{ isset($state->max_delayed) ? ($state->max_delayed / 3600) : 0 }}">
                <label class="col-3" style="">ساعت عقب افتادگی</label>
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label>افراد مجاز</label>
                <select name="allowed_owners[]" multiple class="select2-standard"
                        data-ajax_url="{{ safe_route('hr.position.getForSelect') }}">
                    @if(isset($state) && $state->allowed_owners && count($state->allowed_owners) > 0)
                        @foreach($state->getAllowedOwners($positions) as $position)
                            <option value="{{ $position->name_en }}"
                                    selected="selected">{{ $position->name_fa }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="col-12">
            <p>راهنمای این مرحله</p>
            <div class="textarea">
                <textarea name="docs" rows="2" class="ltr">{!! $variable->docs ?? '' !!}</textarea>
            </div>
        </div>

        <div class="col-12">
            <div class="row d-flex align-items-center">
                <div class="col-8">
                    <label>
                        <input class="switch" type="checkbox"
                               name="is_active" {{ !isset($state) || $state->is_active ? 'checked' : ''  }}>
                        <span> وضعیت فعال</span>
                    </label>
                </div>
                <div class="col-4 d-flex">
                    <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</form>
