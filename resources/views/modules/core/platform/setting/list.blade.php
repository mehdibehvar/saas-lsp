@extends('layouts.base')
@section('title', 'تنظیمات ماژول ' . $modules[$module] ?? '')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات '.($modules[$module] ?? '')])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات ماژول {{ $modules[$module] ?? '' }}</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <form class="ajax-form" method="post" action="{{ route('platform.setting.update') }}"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <input type="hidden" name="module" value="{{ $module }}">
                    <input type="hidden" name="api_key" value="{{ generateStorageJWTToken(auth()->id()) }}">
                    @foreach($settings as $subModuleSlug => $subModuleSettings)
                        @if(! empty($subModuleSlug))
                            <div
                                class="line-separator {{ $loop->first ? 'first' : '' }}">{{ $modules[$subModuleSlug] ?? '' }}</div>
                        @endif
                        @foreach($subModuleSettings as $setting)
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
                                    <div class="col-sm-4">
                                        <div class="input textarea">
                                            <textarea class="{{ $setting->type->isJson() ? 'pretty-json' : '' }} @if($setting->payload?->is_ltr) ltr @endif"
                                                      name="{{ $setting->key }}" id="" cols="30"
                                                      placeholder="{{ $setting->title }}"
                                                      rows="3">{!! $setting->value !!}</textarea>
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
                                                   @if($setting->value) checked="checked" @endif>
                                            <input class="switch" type="checkbox" name="{{ $setting->key }}"
                                                   value="{{ $setting->value }}"
                                                   @if($setting->value) checked="checked" @endif>
                                            {{ $setting->title }}
                                        </label>
                                    </div>
                                @elseif($setting->type->isEnum() && isset($setting->payload->namespace) && method_exists($setting->payload->namespace, 'cases'))
                                    <div class="col-sm-4">
                                        <select class="select2 {{ ($setting->payload->is_ltr ?? false) ? 'ltr' : '' }}"
                                                {{ ($setting->payload->is_multiple ?? false) ? 'multiple="multiple"' : '' }}
                                                name="{{ $setting->key }}{{ ($setting->payload->is_multiple ?? false) ? '[]' : '' }}">
                                            <option>انتخاب کنید ...</option>
                                            @foreach($setting->payload->namespace::cases() as $case)
                                                @php($isSelected = ($setting->payload->is_multiple ?? false) && $setting->value ? in_array($case->value, json_decode($setting->value, true)) : $case->value == $setting->value)
                                                <option
                                                    value="{{ $case->value }}" {{ $isSelected ? 'selected' : '' }}>{{ method_exists($case, 'toPersian') ? $case->toPersian() : $case->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @elseif($setting->type->isEntity() && isset($setting->payload->entity) &&
                                         isset($setting->payload->method) && method_exists($setting->payload->entity, $setting->payload->method))
                                    <div class="col-sm-4">
                                        <select class="select2 {{ ($setting->payload->is_ltr ?? false) ? 'ltr' : '' }}"
                                                {{ ($setting->payload->is_multiple ?? false) ? 'multiple="multiple"' : '' }}
                                                name="{{ $setting->key }}{{ ($setting->payload->is_multiple ?? false) ? '[]' : '' }}">
                                            <option>انتخاب کنید ...</option>
                                            @foreach($setting->payload->entity::{$setting->payload->method}() as $value => $label)
                                                @php($isSelected = ($setting->payload->is_multiple ?? false) && $setting->value ? in_array($value, json_decode($setting->value, true)) : $value == $setting->value)
                                                <option
                                                    value="{{ $value }}" {{ $isSelected ? 'selected' : '' }}>{{ $label }}</option>
                                            @endforeach
                                        </select>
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
                    @endforeach
                    <div class="row my-3 align-items-center">
                        <div class="col-12">
                            <button type="submit" class="btn-primary px-5">ذخیره و ارسال</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
    <script>
        $(document).ready(function () {
            $('textarea.pretty-json').each(function (index, element) {
                let ugly = element.value,
                    obj = JSON.parse(ugly),
                    pretty = JSON.stringify(obj, undefined, 4);
                element.value = pretty;
            })
        })
    </script>
@endsection

