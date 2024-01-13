@extends('layouts.base')
@section('title', 'متای دوره آموزشی')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('hlms.course.list') => 'دوره ها', 'متای دوره آموزشی'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section class="gap-0">
            <div class="header p-0 card-info sticky-header">
                <div class="item">
                    <i class="icon si-edit-3"></i>
                    <div class="text">
                        <span class="title">ویرایش متای دوره آموزشی {{ $course->name_fa }}</span>
                    </div>
                </div>
            </div>
            <section data-jsc="tabs">

                @relativeInclude('metadata-partials.tabs')

                {{--تقویم آموزشی--}}
                @relativeInclude('metadata-partials.calendar-form')

                {{--بنر--}}
                @relativeInclude('metadata-partials.banner-form')

                {{--ویدیو معرفی--}}
                @relativeInclude('metadata-partials.intro-video')

                {{--کاتالوگ--}}
                @relativeInclude('metadata-partials.catalogue')

                {{--رنگ و آیکن--}}
                @relativeInclude('metadata-partials.icon-color')

            </section>
        </section>
    </div>
@endsection
