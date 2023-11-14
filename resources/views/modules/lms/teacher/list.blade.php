@extends('layouts.base')
@section('title', 'مدرسین')
@section('breadcrumb')
    @component('Component::breadcrumbs')
        @slot('items', ['هیئت علمی'])
        @endcomponent
    @endsection
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('lms.teacher.list') }}" class="item active">
                    <i class="icon si-user-square"></i>
                    <div class="text">
                        <span class="title">مدرسین</span>
                    </div>
                </a>
                <a href="{{ route('lms.mentor.list') }}" class="item">
                    <i class="icon si-user-circle"></i>
                    <div class="text">
                        <span class="title">منتورها</span>
                    </div>
                </a>
                @include('Component::search-box', [
                    'parent_class' => 'item py-0 me-auto',
                    'input_class' => 'start',
                ])
            </div>
            <div class="content tab-content active">
                @foreach ($teachers as $teacher)
                    @relativeInclude('partials._teacher-item')
                @endforeach

                <div class="row row-fix-m">
                    <div class="col-12 pt-4">
                        {{ $teachers->appends(request()->all())->links('Component::pagination') }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
