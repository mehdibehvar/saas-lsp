@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('breadcrumb')
    <span class="t-title px-2">{{$lesson->name_fa}}</span>
@endsection
@section('content')
    <div class="dash-content p-stable">
        @relativeInclude('show-partials.accordion')
        <section class="transparent" id="lesson_sections">
            <section class="transparent padding-e">
                <div class="header p-0 bg-transparent padding-e">
                    <span class="t-title lg">{{ $lesson->name_fa }}</span>
                    <button type="button" class="btn-circle me-auto si-bookmark-plus-r"></button>
                </div>
            </section>
            @foreach($sections as $section)
                @relativeInclude('show-partials.section-content')
            @endforeach

        </section>
    </div>
@endsection
@section('footer')
    {{--    @include('Script::player-videojs')--}}
@endsection

@section('modals')
    <form method="POST" action="{{ route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id]) }}" class="modal sm" id="next_section"
          data-jsc="ajax-form" data-after-success="append" style="display: none;">
        @csrf
        <input type="hidden" name="backurl" value="">

        <div class="card mb-0">
            <div class="header">
                <div class="content-header">تکمیل جلسه</div>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <p class="content">آیا اطمینان دارید؟</p>
            </div>
            <div class="footer ms-auto">
                <button class="btn btn-outline-danger">حذف</button>
            </div>
        </div>
    </form>
@endsection
