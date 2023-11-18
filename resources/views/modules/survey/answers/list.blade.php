@extends('layouts.base')
@section('title', 'لیست پاسخنامه')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', [route('survey.list')=>'پرسشنامه‌ها','لیست پاسخنامه'])
    @endcomponent
@endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content me-auto">
                    <select class="select2 sm"></select>
                </div>
                <div class="col-xl-2 col-lg-3 col-sm-4 col-7 d-none d-sm-inline filter-content">
                    <select class="select2 sm"></select>
                </div>
            </div>
            <div class="content">
                @forelse($answersheets as $answersheet)
                    @relativeInclude('partials._answers-item',['answersheet'=> $answersheet])
                @empty
                @endforelse
            </div>
            <div class="row row-fix-m">
                <div class="col-12 pt-4">
                    {{ $answersheets->appends(request()->all())->links('Component::pagination') }}
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
