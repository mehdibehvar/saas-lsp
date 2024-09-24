<form class="ajax-form" method="post" action="{{ safe_route('core.setting.storeModuleSettings', $module) }}"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <input type="hidden" name="module" value="{{ $module }}">
    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
    @foreach($settings as $subModuleSlug => $subModuleSettings)
        @if(! empty($subModuleSlug))
            <div class="line-separator {{ $loop->first ? 'first' : '' }}">
                {{ $modules[$subModuleSlug] ?? '' }}
            </div>
        @endif
        @foreach($subModuleSettings as $setting)
            <div class="row mb-4 align-items-center">
                <div class="col-sm-4">
                    <label class="fs-17 fw-700 d-block">{{ $setting->title }}</label>
                    @if($setting->description)
                        <div
                            class="{{ strlen($setting->description) == strlen(utf8_decode($setting->description)) ? 'ltr' : '' }}">
                            <p class="fs-14 text-secondary-85">{!! $setting->description !!}</p>
                        </div>
                    @endif
                </div>
                <div class="col-sm-8">
                    @if($setting->type->isText() || $setting->type->isNumber() || $setting->type->isEmail())
                        <div class="input">
                            <input type="{{ $setting->type }}" name="{{ $setting->key }}"
                                   value="{{ $setting->value }}" placeholder="{{ $setting->title }}"
                                   class="@if($setting->payload?->is_ltr) ltr @endif">
                        </div>
                    @elseif($setting->type->isDate())
                        <div class="input">
                            <input type="text" name="{{ $setting->key }}"
                                   placeholder="{{ $setting->title }}"
                                   value="{{ $setting->value }}" class="datepicker ltr pdp-el">
                        </div>
                    @elseif($setting->type->isTextarea() || $setting->type->isJson())
                        <div class="input textarea">
                            <textarea
                                class="{{ $setting->type->isJson() ? 'pretty-json' : '' }} @if($setting->payload?->is_ltr) ltr @endif"
                                name="{{ $setting->key }}" id="" cols="30"
                                placeholder="{{ $setting->title }}"
                                rows="3">{!! $setting->value !!}</textarea>
                        </div>
                    @elseif($setting->type->isSelect())
                        <select
                            class="@if(($setting->payload->is_ltr ?? false)) ltr @endif {{ ($setting->payload->is_multiple ?? false) ? 'select2' : '' }}"
                            {{ ($setting->payload->is_multiple ?? false) ? 'multiple="multiple"' : '' }} name="{{ $setting->key }}{{ ($setting->payload->is_multiple ?? false) ? '[]' : '' }}">
                            <option disabled>انتخاب کنید ...</option>
                            @if($setting->options)
                                @foreach($setting->options as $key => $value)
                                    @php($isSelected = ($setting->payload->is_multiple ?? false) && $setting->value ? in_array($key, json_decode($setting->value, true)) : $key == $setting->value)
                                    <option
                                        value="{{$key}}" {{ $isSelected ? 'selected' : '' }}>{{ $value }}</option>
                                @endforeach
                            @endif
                        </select>
                    @elseif($setting->type->isRadio() && $setting->options)
                        @foreach($setting->options as $key => $value)
                            <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                                <input type="{{$setting->type}}" name="{{ $setting->key }}"
                                       value="{{ $key }}"
                                       @if($key == $setting->value) checked="checked" @endif>
                                {{ $value }}
                            </label>
                        @endforeach
                    @elseif($setting->type->isCheckbox() && $setting->options)
                        @foreach($setting->options as $key => $value)
                            <label
                                class="ms-3 @if($setting->payload->is_ltr ?? false) ltr @endif">
                                <input type="{{$setting->type}}" name="{{ $setting->key }}[]"
                                       value="{{ $key }}"
                                       @if($setting->value && in_array($key,json_decode($setting->value, true))) checked="checked" @endif>
                                {{ $value }}
                            </label>
                        @endforeach
                    @elseif($setting->type->isFile())
                        <v-uploader
                            :simple-uploader="true"
                            :has-preview="true"
                            entity-type="{{ $setting->getMorphClass() }}"
                            entity-id="{{ $setting->id }}"
                            thumb-class="full-width"
                            uploader-text="{{$setting->title}}"
                            key-name="{{ $setting->key }}"
                         >
                       </v-uploader>
                        @if($setting->value)
                            <a target="_blank" href="{{ $setting->value }}"
                               class="fs-13 text-secondary-70">{{ $setting->value }}</a>
                        @endif
                    @elseif($setting->type->isBoolean())
                        <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                            <input class="switch" type="checkbox" name="{{ $setting->key }}"
                                   value="1"
                                   @if($setting->value) checked="checked" @endif>
                            {{ $setting->title }}
                        </label>
                    @elseif($setting->type->isEnum() && isset($setting->payload->namespace) && method_exists($setting->payload->namespace, 'cases'))
                        <select
                            class="select2 {{ ($setting->payload->is_ltr ?? false) ? 'ltr' : '' }}"
                            {{ ($setting->payload->is_multiple ?? false) ? 'multiple="multiple"' : '' }}
                            name="{{ $setting->key }}{{ ($setting->payload->is_multiple ?? false) ? '[]' : '' }}">
                            <option>انتخاب کنید ...</option>
                            @foreach($setting->payload->namespace::cases() as $case)
                                @php($isSelected = ($setting->payload->is_multiple ?? false) && $setting->value ? in_array($case->value, json_decode($setting->value, true)) : $case->value == $setting->value)
                                <option
                                    value="{{ $case->value }}" {{ $isSelected ? 'selected' : '' }}>{{ method_exists($case, 'toPersian') ? $case->toPersian() : $case->name }}</option>
                            @endforeach
                        </select>
                    @elseif($setting->type->isEntity() && isset($setting->payload->entity) &&
                             isset($setting->payload->method) &&
                              method_exists($setting->payload->entity, $setting->payload->method))
                        <select
                            class="select2 {{ ($setting->payload->is_ltr ?? false) ? 'ltr' : '' }}"
                            {{ ($setting->payload->is_multiple ?? false) ? 'multiple="multiple"' : '' }}
                            name="{{ $setting->key }}{{ ($setting->payload->is_multiple ?? false) ? '[]' : '' }}">
                            <option>انتخاب کنید ...</option>
                            @foreach($setting->payload->entity::{$setting->payload->method}() as $value => $label)
                                @php($isSelected = ($setting->payload->is_multiple ?? false) && $setting->value ? in_array($value, json_decode($setting->value, true)) : $value == $setting->value)
                                <option
                                    value="{{ $value }}" {{ $isSelected ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    @elseif($setting->type->isColor())
                        <div class="input-group ltr">
                            <input type="{{ $setting->type }}" class="min-w-fit color" autocomplete="off"
                                   style="max-width: 60px;height:46px" value="{{ $setting->value }}" >
                            <input type="text" name="{{ $setting->key }}"
                                   class="base-color" value="{{ $setting->value }}">
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @endforeach
    <div class="row my-3 align-items-center">
        <div class="col-12">
            <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
        </div>
    </div>
</form>
