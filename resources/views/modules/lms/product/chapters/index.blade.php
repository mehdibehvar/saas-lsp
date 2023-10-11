@extends('layouts.base')
@section('title', 'دوره متخصص php')
@section('content')
    <div class="dash-content section-enrollment-chapters p-stable">
        <section class="parent p-stable">
            <section class="course-header bg-secondary"
                     style="--banner: url('{{ $product->banner_url }}')">
                <div class="text primary">
                    <span class="title">{{ $product->title }}</span>
                    @if(!is_null($product->mainTeacher()?->full_name))
                        <small class="subtitle">{{ $product->mainTeacher()?->full_name }}</small>
                    @endif
                </div>
                <div class="divider">
                    <div class="text">
                        <span class="title">{{ to_persian($product->available_chapters_count) }}</span>
                        <small class="subtitle">سرفصل</small>
                    </div>
                    <div class="text">
                        <span class="title">{{ to_persian($product->available_items_count) }}</span>
                        <small class="subtitle">جلسه</small>
                    </div>
                    <div class="text">
                        <span class="title">{{ to_persian(convert_seconds_to_hour($product->attachment_duration_sum)) }}</span>
                        <small class="subtitle">ساعت</small>
                    </div>
                </div>
            </section>
            <section class="no-header">
                <div class="content padding">
                    @foreach($chapters as $chapter)
                        <a href="{{ route('course.item',[$product->slug ,$chapter->id, $chapter->firstItemOfChapter()?->id ?? 0]) }}"
                           class="list-row grid">
                            <div class="content">
                                <div class="scrollable">
                                    @include('Component::progress-circle', ['percent' =>( $chapter->log?->progress_percent ?? 0)])
                                    <div class="list-col full">
                                        <span class="title md">{{ $chapter->title }}</span>
                                        <small class="subtitle">
                                        <span class="subtitle">
                                            <i class="si-play-circle-r"></i>
                                            {{ to_persian($chapter->items_count).' جلسه' }}</span>
                                            <span class="me-4 subtitle">
                                            <i class="si-clock-r"></i>
                                            {{ (to_persian(convert_seconds_to_hour($chapter->attachment_duration_sum))).' ساعت' }}</span>
                                        </small>
                                    </div>
                                </div>
                                    <?php
                                    $progressPercent = $chaptersLog[$chapter->id]?->progress_percent ?? 0;
                                    $progressBg = '';
                                    if ($progressPercent > 70) {
                                        $progressBg = 'bg-success';
                                    }
                                    ?>
                                <span class="progress sm d-none" style="width: 70px;">
                                            <span class="{{ $progressBg }}"
                                                  style="width: {{ $progressPercent }}%"></span>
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
