@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('content')
    <div class="dash-content section-enrollment-screen">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-play-circle"></i>
                    <div class="text">
                        <span class="title">دوره‌های من</span>
                    </div>
                </div>
            </div>
            <div class="content tab-content active">
                <div class="row row-lg row-fix-m">
                    @foreach($enrollments as $enrollment)
                        @relativeInclude('partials._enrollment-item-old')
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
