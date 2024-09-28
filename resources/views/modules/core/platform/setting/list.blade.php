@extends('layouts.base')

@section('title', 'تنظیمات ماژول ' . $modules[$module] ?? '')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات ' . ($modules[$module] ?? '')])
    @endcomponent
@endsection

@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info sticky-header">
                @relativeInclude('partials._setting-tab', [
                    'isActive' => !request()->filled('tab'),
                    'tabs' => $tabs,
                ])
                <x-setting-modules :module="$module" type="tab"></x-setting-modules>
            </div>

            @foreach($transformedSettings as $tab => $tabSettings)
                <div class="tab-content {{ request()->query('tab', 'default') == $tab ? 'active' : '' }}" id="{{ $tab }}">
                    @if(collect($tabSettings['settings'])->contains(function($setting) { return isset($setting['view']); }))
                        @foreach($tabSettings['settings'] as $setting)
                            @if(isset($setting['view']) && $setting['view'])
                                @include($setting['view'], [
                                       'settings' => is_string($setting['value']) && is_array(json_decode($setting['value'], true)) ? json_decode($setting['value'], true) : $setting['value'],
                                       'module' => $module
                                   ])
                            @endif
                        @endforeach
                    @elseif(!empty($tabSettings['settings']))
                        @relativeInclude('partials._setting-form', ['tabSettings' => $tabSettings, 'module' => $module])
                    @else
                        <p class="alert bg-warning sm">در حال حاضر برای ماژول {{ $modules[$module] ?? '' }} تنظیماتی وجود ندارد.</p>
                    @endif
                </div>
            @endforeach


        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
    <script type="module">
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
