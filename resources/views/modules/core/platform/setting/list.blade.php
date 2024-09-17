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
                    'title' =>
                        'تنظیمات
                                                ماژول ' .
                        ($modules[$module] ?? ''),
                ])
                <x-setting-modules :module="$module" type="tab"></x-setting-modules>
            </div>
            <div class="tab-content padding {{ !request()->filled('tab') || request('tab') == 'general' ? 'active' : '' }}">
                @if (!$settings->isEmpty())
                    @relativeInclude('partials._setting-form')
                @else
                    <p class="alert bg-warning sm">در حال حاضر برای ماژول {{ $modules[$module] ?? '' }} تنظیماتی وجود
                        ندارد.</p>
                @endif
            </div>
            <x-setting-modules :module="$module" type="content"></x-setting-modules>
        </section>
    </div>
@endsection

@section('footer')
    @include('Script::date-picker')
    <script type="module">
        $(document).ready(function() {
            $('textarea.pretty-json').each(function(index, element) {
                let ugly = element.value,
                    obj = JSON.parse(ugly),
                    pretty = JSON.stringify(obj, undefined, 4);
                element.value = pretty;
            })
        })
    </script>
@endsection
