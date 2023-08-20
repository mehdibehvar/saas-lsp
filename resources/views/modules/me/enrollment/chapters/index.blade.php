@extends('layouts.base')
@section('title', 'دوره متخصص php')
@section('content')
    <div class="dash-content section-enrollment-chapters p-stable">
        <section class="parent p-stable">
            <section class="course-header bg-secondary" style="--banner: url('{{ asset('img/demo/course-banner.png') }}')">
                <img src="{{ asset('img/demo/language/nodejs.svg') }}" alt="" class="course-icon">
                <div class="text primary">
                    <span class="title">{{ FAKER('course') }}</span>
                    <small class="subtitle">{{ FAKER('full_name') }}</small>
                </div>
                <div class="divider">
                    <div class="text">
                        <span class="title">{{ to_persian(rand(1,100)) }}</span>
                        <small class="subtitle">سرفصل</small>
                    </div>
                    <div class="text">
                        <span class="title">{{ to_persian(rand(1,100)) }}</span>
                        <small class="subtitle">جلسه</small>
                    </div>
                    <div class="text">
                        <span class="title">{{ to_persian(rand(1,100)) }}</span>
                        <small class="subtitle">ساعت</small>
                    </div>
                </div>
            </section>
            <section class="no-header">
                <div class="content padding">
                    @for($i=0;$i<=30;$i++)
                        <a href="/" class="list-row grid">
                            <div class="content">
                                <div class="scrollable">
                                    @include('Component::progress-circle', ['percent' => rand(1,100)])
                                    <div class="list-col full">
                                        <span class="title md">{{ FAKER('chapters') }}</span>
                                        <small class="subtitle">
                                        <span class="subtitle">
                                            <i class="si-play-circle-r"></i>
                                            {{ to_persian(rand(1,40)).' جلسه' }}</span>
                                            <span class="me-4 subtitle">
                                            <i class="si-clock-r"></i>
                                            {{ to_persian(rand(1,10)).' ساعت' }}</span>
                                        </small>
                                    </div>
                                </div>
                                    <?php
                                    $progressPercent = rand(1,100);
                                    $progressBg = '';
                                    if($progressPercent > 70){
                                        $progressBg = 'bg-success';
                                    }
                                    ?>
                                <span class="progress sm d-none" style="width: 70px;">
                                            <span class="{{ $progressBg }}" style="width: {{ $progressPercent }}%"></span>
                                        </span>
                                <button class="btn-circle si-chevron-left-r btn-white sm me-2"></button>
                            </div>
                        </a>
                    @endfor
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
@endsection
