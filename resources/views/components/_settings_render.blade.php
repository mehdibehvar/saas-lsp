<form class="ajax-form mt-2" method="post" action="{{ route('platform.setting.update') }}"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="module" value="{{ $module }}">
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    @foreach($settings as $setting)
        <div class="row mb-3 align-items-center">
            <div class="col-sm-4">
                <label class="fs-20 fw-700 d-block">{{ $setting->title }}</label>
            </div>
            @if($setting->type->isText() || $setting->type->isNumber() || $setting->type->isEmail())
                <div
                    class="col-sm-{{ $setting->type == 'number' ? '2' : '4' }}">
                    <div class="input">
                        <input type="{{ $setting->type }}" name="{{ $setting->key }}"
                               value="{{ $setting->value }}" placeholder="{{ $setting->title }}"
                               class="@if($setting->payload?->is_ltr) ltr @endif">
                    </div>
                </div>
            @elseif($setting->type->isDate())
                <div class="col-sm-4">
                    <div class="input">
                        <input type="text" name="{{ $setting->key }}"
                               placeholder="{{ $setting->title }}"
                               value="{{ $setting->value }}" class="datepicker ltr pdp-el">
                    </div>
                </div>
            @elseif($setting->type->isTextarea() || $setting->type->isJson())
                <div class="col-sm-6">
                    <div class="input textarea">
                                            <textarea
                                                class="{{ $setting->type->isJson() ? 'pretty-json' : '' }} @if($setting->payload?->is_ltr) ltr @endif"
                                                name="{{ $setting->key }}" id="" cols="30"
                                                placeholder="{{ $setting->title }}"
                                                rows="5">{!! $setting->value !!}</textarea>
                    </div>
                </div>
            @elseif($setting->type->isSelect())
                <div class="col-sm-4">
                    <select
                        class="@if(($setting->payload->is_ltr ?? false)) ltr @endif {{ ($setting->payload->is_multiple ?? false) ? 'select2' : '' }}"
                        {{ ($setting->payload->is_multiple ?? false) ? 'multiple="multiple"' : '' }} name="{{ $setting->key }}{{ ($setting->payload->is_multiple ?? false) ? '[]' : '' }}">
                        <option>انتخاب کنید ...</option>
                        @if($setting->options)
                            @foreach($setting->options as $key => $value)
                                @php($isSelected = ($setting->payload->is_multiple ?? false) && $setting->value ? in_array($key, json_decode($setting->value, true)) : $key == $setting->value)
                                <option
                                    value="{{$key}}" {{ $isSelected ? 'selected' : '' }}>{{ $value }}</option>
                            @endforeach
                        @endif
                    </select>
                </div>
            @elseif($setting->type->isRadio())
                <div class="col-sm-4">
                    @if($setting->options)
                        @foreach($setting->options as $key => $value)
                            <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                                <input type="{{$setting->type}}" name="{{ $setting->key }}"
                                       value="{{ $key }}"
                                       @if($key == $setting->value) checked="checked" @endif>
                                {{ $value }}
                            </label>
                        @endforeach
                    @endif
                </div>
            @elseif($setting->type->isCheckbox())
                <div class="col-sm-4">
                    @if($setting->options)
                        @foreach($setting->options as $key => $value)
                            <label class="ms-3 @if($setting->payload->is_ltr ?? false) ltr @endif">
                                <input type="{{$setting->type}}" name="{{ $setting->key }}[]"
                                       value="{{ $key }}"
                                       @if($setting->value && in_array($key,json_decode($setting->value, true))) checked="checked" @endif>
                                {{ $value }}
                            </label>
                        @endforeach
                    @endif
                </div>
            @elseif($setting->type->isFile())
                <div class="col-sm-4">
                    <label class="btn sm w-100 position-relative" for="{{ $setting->key }}">
                        <i class="{{ $setting->payload?->icon }}"></i>
                        <span>{{ $setting->title }}</span>
                        <input type="file" name="{{ $setting->key }}" id="{{ $setting->key }}"
                               class="d-none">
                    </label>
                    @if($setting->value)
                        <a target="_blank" href="{{ $setting->value }}"
                           class="fs-13 text-secondary-70">{{ $setting->value }}</a>
                    @endif
                </div>
            @elseif($setting->type->isBoolean())
                <div class="col-sm-4">
                    <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                        <input type="hidden" name="{{ $setting->key }}" value="0"
                               @if($setting->value == 0) checked="checked" @endif>
                        <input class="switch" type="checkbox" name="{{ $setting->key }}"
                               value="1"
                               @if($setting->value == 1) checked="checked" @endif>
                        {{ $setting->title }}
                    </label>
                </div>
            @endif
            @if($setting->description)
                <div
                    class="col-sm-4 {{ strlen($setting->description) == strlen(utf8_decode($setting->description)) ? 'ltr' : '' }}">
                    <p class="fs-14 text-secondary-85">{!! $setting->description !!}</p>
                </div>
            @endif
        </div>
    @endforeach
    <div class="row my-3 align-items-center">
        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
        </div>
    </div>
</form>

@push('scripts')
    @include('Script::date-picker')
    <script>
        $(document).ready(function () {
            $('textarea.pretty-json').each(function (index, element) {
                let ugly = element.value,
                    obj = JSON.parse(ugly),
                    pretty = JSON.stringify(obj, undefined, 4);
                element.value = pretty;
            })

            $('select[name=link_shortener_default_domain]').select2({
                dir: 'ltr',
                ajax: {
                    url: '{{ route('core.shortlink.domains') }}',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        let results = data.data.data.map(item => {
                            let name = item.name.replace('https://', '').replace('http://', '');

                            return {
                                id: item.id + ',' + name,
                                text: name,
                            };
                        });

                        return {
                            results: results,
                        };
                    }
                }
            })
        })
    </script>
@endpush

