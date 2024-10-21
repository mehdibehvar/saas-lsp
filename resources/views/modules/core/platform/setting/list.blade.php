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
                    'tabs' => $transformedSettings,
                ])
            </div>
            @foreach($transformedSettings as $tab )
                <div class="tab-content padding {{ $tab->isActive() ? 'active' : '' }}" id="{{ $tab->getSlug() }}">
                @if($tab->hasView())
                        @foreach($tab->getViews() as $setting)
                                @include($setting['view'], [
                                       'settings' => $setting['value'],
                                       'module' => $module
                                   ])
                        @endforeach
                    @elseif($tab->hasSettings())
                        @relativeInclude('partials._setting-form', ['tabSettings' => $tab->settings, 'module' => $module])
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
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/pretty-json.js') }}"></script>
@endsection
