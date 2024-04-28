<form
        action="{{ isset($state) ? safe_route('bpms.state.update', ['workflow' => $workflow->id, 'state' => $state->id]) : safe_route('bpms.state.store', $workflow->id) }}"
        method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="row">
        <div class="col-sm-6">
            <div class="input-group">
                <label>عنوان فارسی</label>
                <input type="text" name="name_fa" value="{{ $state->name_fa ?? '' }}">
            </div>
        </div>

        <div class="col-sm-6">
            <div class="input-group">
                <label>عنوان انگلیسی</label>
                <input type="text" name="name_en" class="ltr" value="{{ $state->name_en ?? '' }}">
            </div>
        </div>

        <div class="col-12">
            <label class="fw-700 ms-4 position-relative lh-1" style="top: -15px">انتخاب رنگ</label>
            <input type="radio" name="color" class="color-check" value="rgb(255, 255, 255)"
                   style="--bg: rgb(255, 255, 255)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(255, 255, 255)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(233, 233, 233)"
                   style="--bg: rgb(233, 233, 233)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(233, 233, 233)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(238,205,235)" style="--bg: rgb(238,205,235)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(238,205,235)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(224,205,238)" style="--bg: rgb(224,205,238)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(224,205,238)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(209,205,238)" style="--bg: rgb(209,205,238)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(209,205,238)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(205,224,238)" style="--bg: rgb(205,224,238)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(205,224,238)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(205,224,238)" style="--bg: rgb(205,224,238)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(205,224,238)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(226,238,205)" style="--bg: rgb(226,238,205)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(226,238,205)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(205,238,222)" style="--bg: rgb(205,238,222)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(205,238,222)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(205,238,232)" style="--bg: rgb(205,238,232)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(205,238,232)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(241,241,202)" style="--bg: rgb(241,241,202)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(241,241,202)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(238,227,205)" style="--bg: rgb(238,227,205)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(238,227,205)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(238,207,205)" style="--bg: rgb(238,207,205)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(238,207,205)' ? 'checked' : '' }}>
            <input type="radio" name="color" class="color-check" value="rgb(241, 188, 188)"
                   style="--bg: rgb(241, 188, 188)"
                    {{ isset($state->payload['color']) && $state->payload['color'] == 'rgb(241, 188, 188)' ? 'checked' : '' }}>
        </div>

        <div class="col-sm-6 col-12">
            <div class="input-group">
                <label>موقعیت</label>
                <select name="position" class="">
                    @foreach(\App\Core\BPMS\Enums\StatePosition::cases() as $case)
                        <option {{ isset($state) && $state->position == $case ? 'selected' : '' }}
                                value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-sm-6 col-12">
            <div class="input-group">
                <label>حداکثر زمان انجام (ساعت)</label>
                <input type="text" class="ltr" name="max_duration"
                       value="{{ isset($state->max_duration) ? $state->max_duration / 3600 : '' }}">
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
