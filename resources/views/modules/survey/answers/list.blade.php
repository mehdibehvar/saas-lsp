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
