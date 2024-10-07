@extends('layouts.base')
@section('title', 'دوره متخصص php')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [
        safe_route('me.enrollment.list') => 'دوره‌های من'
        ])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content section-enrollment-chapters p-stable">
        <section class="parent p-stable">
            <section class="course-header bg-secondary"
                     style="--banner: url('{{ get_media_url($product->banner) }}')">
                <div class="text primary">
                    <span class="title">{{ $product->title }}</span>
                    @if(!is_null($product->main_teacher))
                        <small class="subtitle">{{ $product->main_teacher->full_name }}</small>
                    @endif
                </div>
                @if($product->items_count > 0)
                    <a href="{{ safe_route('course.resume', $product) }}" class="btn sm">
                        ادامه دوره
                    </a>
                @endif
                <div class="divider">
                    <div class="text">
                        <span class="title">{{ to_persian($product->chapters_count) }}</span>
                        <small class="subtitle">سرفصل</small>
                    </div>
                    <div class="text">
                        <span class="title">{{ to_persian($product->items_count) }}</span>
                        <small class="subtitle">جلسه</small>
                    </div>
                    <div class="text">
                        <span class="title">{{ to_persian($product->items_count > 0 ? convert_seconds_to_hour($product->attachment_duration_sum) : 0) }}</span>
                        <small class="subtitle">ساعت</small>
                    </div>
                </div>
            </section>
            <section class="no-header">
                <div class="content safe_route('">
                    @foreach($product->publishedChapters as $chapter)
                        <a href="{{ safe_route('course.chapter', [$product->slug, 'chapterId' => $chapter->id]) }}"
                           class="list-row grid">
                            <div class="content">
                                <div class="scrollable">
                                    @include('Component::progress-circle', ['percent' =>( $chapter->log?->progress_percent ?? 0)])
                                    <div class="list-col full">
                                        <span class="title md">{{ $chapter->title }}</span>
                                        <small class="subtitle">
                                        <span class="subtitle">
                                            <i class="si-play-circle-r"></i>
                                            {{ to_persian($chapter->published_items_count).' جلسه' }}</span>
                                            <span class="me-4 subtitle">
                                            <i class="si-clock-r"></i>
                                            {{ (to_persian(convert_seconds_to_hour($chapter->attachment_duration_sum))).' ساعت' }}</span>
                                        </small>
                                    </div>
                                </div>
                                    <?php
                                    $progressPercent = $chapter->log?->progress_percent ?? 0;
                                    $progressBg = '';
                                    if ($progressPercent > 70) {
                                        $progressBg = 'bg-success';
                                    }
                                    ?>
                                <span class="progress sm d-none" style="width: 70px;">
                                    <span class="{{ $progressBg }}" style="width: {{ $progressPercent }}%"></span>
                                </span>
                                <button class="btn-circle si-chevron-left-r btn-white sm me-2"></button>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
@endsection
