@extends('layouts.base')
@section('title', 'widget')
@section('content')
<div class="dash-content p-stable">
    <section class="parent">
        @include('components.widgets-title', ['title'=>'ویجت آمار کلی مدرس'])
        @include('widgets.widget.teacher-general-statistics')
        <!-- ------- -->
        @include('components.widgets-title', ['title'=>'ویجت آمار فروش ماهانه مدرس'])
        @include('widgets.widget.teacher-monthly-sale')
        <!-- ----------- -->
        @include('components.widgets-title', ['title'=> 'ویجت فروش دوره های مدرس'])
        @include('widgets.widget.teacher-courses-sale')
        <!-- ---------------- -->
        @include('components.widgets-title', ['title'=> 'ویجت آمار کلی منتور'])
        @include('widgets.widget.mentor-general-statistics')
        <!-- --------------- -->
        @include('components.widgets-title', ['title'=>'ویجت تاپیک های فعال منتور'])
        @include('widgets.widget.mentor-topics')
        <!-- ----------------- -->
        @include('components.widgets-title', ['title'=>'ویجت فعالیت زمانی منتور'])
        @include('widgets.widget.mentor-time-activity')

        @include('components.widgets-title', ['title'=>'ویجت آمار کلی نیروی CRM'])
        @include('widgets.widget.crm-general-statistics')

        @include('components.widgets-title', ['title'=>'ویجت پیگیری های من'])
        @include('widgets.widget.myPursuit-widget')

        @include('components.widgets-title', ['title'=>'ویجت آمار پیگیری های من'])
        @include('widgets.widget.myPursuit-statistics-widget')
    </section>
</div>
@endsection
@section('footer')
@include('Script::date-picker')
@include('Script::apexcharts')
@include('Script::swiper')

<script src="{{ Vite::asset('resources/js/pages/widgets.js') }}">
</script>
@endsection
