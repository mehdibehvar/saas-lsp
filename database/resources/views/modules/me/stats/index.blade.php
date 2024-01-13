@extends('layouts.base')
@section('title', 'درآمدهای من')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['درآمدهای من'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content p-stable">
        <section class="parent">
            <section class="transparent">
                @relativeInclude('partials._stats')
            </section>
            <section>
                <div class="header p-0 card-info sticky-header">
                    <div class="item active">
                        <div class="text">
                            <span class="title">آمار و فاکتورهای مالی</span>
                        </div>
                    </div>
                </div>
                <div class="content ">
                    @foreach($enrollments as $enrollment)
                        @relativeInclude('partials._income-item')
                    @endforeach
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
@endsection
