@extends('app.default.layout.base')
@section('title', 'تنظیمات ماژول ' . strtoupper(request()->get('module')))
@section('content')
    <div class="dash-content p-stable">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span
                            class="title">تنظیمات ماژول {{ $modules[$module] }}</span>
                    </div>
                </div>
            </div>
            <div class="content padding">
                <form class="ajax-form" method="post" action="{{ route('platform.setting.update') }}"
                      data-jsc="ajax-form" data-after-success="refresh">
                    @csrf
                    <input type="hidden" name="module" value="{{ request()->get('module') }}">
                    @foreach($settings as $subModuleSlug => $subModuleSettings)
                        <div
                            class="line-separator @if($loop->first) first @endif ">{{ $modules[$subModuleSlug] ?? 'تنظیمات کلی ماژول ' . $modules[$module]}}</div>
                        @foreach($subModuleSettings as $setting)
                            <div class="row mb-3 align-items-center">
                                <div class="col-sm-4">
                                    <label class="fs-20 fw-700 d-block">{{ $setting->title }}</label>
                                    <span>{{ $setting->description }}</span>
                                </div>
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::Text) or $setting->type->is(\App\Core\Platform\Enums\SettingType::Number))
                                    <div
                                        class="col-sm-{{ $setting->type == 'number' ? '2' : '4' }}">
                                        <div class="input">
                                            <input type="{{ $setting->type }}" name="{{ $setting->key }}"
                                                   value="{{ $setting->value }}"
                                                   class="@if($setting->payload?->is_ltr) ltr @endif">
                                            <label>{{ $setting->title }}</label>
                                        </div>
                                    </div>
                                @endif
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::Date))
                                    <div class="col-sm-4">
                                        <div class="input">
                                            <input type="text" name="{{ $setting->key }}"
                                                   value="{{ $setting->value }}" class="datepicker ltr pdp-el">
                                            <label>{{ $setting->title }}</label>
                                        </div>
                                    </div>
                                @endif
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::TextArea))
                                    <div class="col-lg-4">
                                        <div class="input textarea">
                                            <textarea class="@if($setting->payload?->is_ltr) ltr @endif"
                                                      name="{{ $setting->key }}" id="" cols="30"
                                                      rows="3">{{ $setting->value }}</textarea>
                                            <label>{{ $setting->title }}</label>
                                        </div>
                                    </div>
                                @endif
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::Select))
                                    <div class="col-sm-4">
                                        <select class="@if($setting->payload?->is_ltr) ltr @endif"
                                                name="{{ $setting->key }}">
                                            <option>انتخاب کنید ...</option>
                                            @foreach($setting->options as $key => $value)
                                                <option value="{{$key}}"
                                                        @if($key == $setting->value) selected="selected" @endif>{{ $value }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::Radio))
                                    <div class="col-sm-8">
                                        @foreach($setting->options as $key => $value)
                                            <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                                                <input type="{{$setting->type}}" name="{{ $setting->key }}"
                                                       value="{{ $key }}"
                                                       @if($key == $setting->value) checked="checked" @endif>
                                                {{ $value }}
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::CheckBox))
                                    <div class="col-sm-8">
                                        @foreach($setting->options as $key => $value)
                                            <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                                                <input type="{{$setting->type}}" name="{{ $setting->key }}[]"
                                                       value="{{ $key }}"
                                                       @if(in_array($key,json_decode($setting->value, true))) checked="checked" @endif>
                                                {{ $value }}
                                            </label>
                                        @endforeach
                                    </div>
                                @endif
                                @if($setting->type->is(\App\Core\Platform\Enums\SettingType::Boolean))
                                    <div class="col-sm-8">
                                        <label class="ms-3 @if($setting->payload?->is_ltr) ltr @endif">
                                            <input type="hidden" name="{{ $setting->key }}" value="0"
                                                   @if($setting->value) checked="checked" @endif>
                                            <input class="switch" type="checkbox" name="{{ $setting->key }}"
                                                   value="{{ $setting->value }}"
                                                   @if($setting->value) checked="checked" @endif>
                                            {{ $setting->title }}
                                        </label>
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
                    <div class="ajax-response mt-4"></div>
                </form>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::date-picker')
    @include('AppScript::magic-suggest')
@endsection

