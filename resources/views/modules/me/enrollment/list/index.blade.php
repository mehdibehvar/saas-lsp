@extends('layouts.base')
@section('title', 'دوره‌های من')
@section('content')
    <div class="dash-content">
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
                        {{ dd() }}
                        @relativeInclude('partials._enrollment-item')
                    @endforeach
                </div>
            </div>
            <div class="content tab-content">
                <div class="row row-lg row-fix-m">
                    <div class="col-xxl-8">
                        <div class="list lg inline hoverable-list bordered">
                            @for($i=1;$i<=6;$i++)
                                @relativeInclude('partials._enrollment-head-item')
                            @endfor

                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
