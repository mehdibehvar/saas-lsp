@extends('layouts.base')
@section('title', 'تنظیمات ماژول ' . $modules[$module] ?? '')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['تنظیمات '.($modules[$module] ?? '')])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section data-jsc="tabs">
            <div class="header p-0 card-info ">
                <a class="item active">
                    <i class="icon si-gear-2"></i>
                    <div class="text">
                        <span class="title">تنظیمات ماژول {{ $modules[$module] ?? '' }}</span>
                    </div>
                </a>
            </div>
            <div class="content padding-x tab-content active" data-jsc="tabs">
                @if(!$settings->isEmpty())
                    @relativeInclude('partials._setting-form')
                @else
                    <p class="alert bg-warning sm">در حال حاضر برای ماژول {{ $modules[$module] ?? '' }} تنظیماتی وجود
                        ندارد.</p>
                @endif
            </div>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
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

