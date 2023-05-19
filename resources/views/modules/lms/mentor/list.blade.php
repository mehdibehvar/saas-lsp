@extends('layouts.base')
@section('title', 'منتورها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <a href="{{ route('lms.teacher.list') }}" class="item">
                    <i class="icon si-user-square"></i>
                    <div class="text">
                        <span class="title">مدرسین</span>
                    </div>
                </a>
                <a href="{{ route('lms.mentor.list') }}" class="item active">
                    <i class="icon si-user-circle"></i>
                    <div class="text">
                        <span class="title">منتورها</span>
                    </div>
                </a>
                <a href="" data-jsc="modal#modal-add-mentor" class="btn-circle sm si-plus-square me-auto"></a>
                @include('Component::search-box', ['parent_class' => 'item py-0','input_class' => 'start'])
            </div>
            <div class="content tab-content active">
                @foreach($mentors as $mentor)
                    @relativeInclude('partials._mentor-item')
                @endforeach
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @relativeInclude('partials._modal-add')
@endsection
@section('footer')
    @include('Script::magic-suggest')
    <script>
        $('.select-js-user').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-courses').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
        $('.select-js-level').magicSuggest({
            placeholder: 'انتخاب کنید ...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
