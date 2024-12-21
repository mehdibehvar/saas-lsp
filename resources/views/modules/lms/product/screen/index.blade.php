@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
            safe_route('me.enrollment.list') => 'دوره‌های من',
            safe_route('course.chapters', $startItemTransformer['product']) => "دوره {$startItemTransformer['product']->title}",
            ])
        @endcomponent
    @endsection
@section('content')
    <div class="dash-content p-stable section-enrollment-screen position-relative">
        @if (isset($startItemTransformer['chapter']))
            <section class="gap-0" data-jsc="tabs">
                <div class="header p-0 card-info" id="header">
                    <div class="item tab active">
                        <span class="title">ویدیو</span>
                    </div>
                    @if ($startItemTransformer['product']->support_type != 'no-support')
                        <div class="item tab">
                            <span class="title">سوالات</span>
                        </div>
                    @endif
                    <div class="item tab ms-auto">
                        <span class="title">نظرات</span>
                    </div>
                    <div class="tab p-0 ps-2 d-flex d-xl-none">
                        <a href="{{ safe_route('course.chapters', [$startItemTransformer['product']]) }}" class="title">
                            سرفصل‌ها
                        </a>
                        <button class="btn-circle" style="font-size: smaller"
                            onclick="toggleClass(this, '.section-chapters', 'show')">
                            جلسات
                        </button>
                    </div>
                </div>
                @relativeInclude('partials.tab-video.index')
                @if ($startItemTransformer['product']->support_type != 'no-support')
                    @relativeInclude('partials.tab-topic.index')
                @endif
                @relativeInclude('partials.tab-review.index')
            </section>
            @relativeInclude('partials.sidebar.index')
        @elseif(count($startItemTransformer['chapters']) > 0)
            <section>
                <div class="screen-alert">
                    <i class="si-alert-circle-r icon"></i>
                    <p class="text">
                        {{ 'برای دوره ' . $startItemTransformer['enrollment']->entity->title . ' محتوا یافت نشد' }}</p>
                </div>
            </section>
            @relativeInclude('partials.sidebar.index')
        @else
            <section>
                <div class="screen-alert">
                    <i class="si-alert-circle-r icon"></i>
                    <p class="text">
                        {{ 'برای دوره ' . $startItemTransformer['enrollment']->entity->title . ' محتوا یافت نشد' }}</p>
                </div>
            </section>
        @endif
    </div>
@endsection
@section('footer')
    @include('Script::arvan-player')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/video-player-handler.js') }}"></script>
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/lms-product-screen.js') }}"></script>

    <script>
        window.addEventListener("load", function() {
            initializePlayerHandler('.video-screen');
        });
    </script>
@endsection
