@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content p-stable">
        @relativeInclude('show-partials.accordion')
        <section class="transparent" id="lesson_sections">
            <section class="transparent">
                <div class="header p-0 bg-transparent">
                    <span class="t-title lg">{{ $lesson->name_fa }}</span>
                    <button type="button" data-jsc="ajax-request" data-after-success="bookmark"
                            data-ajax='{"route": "{{ route('core.bookmark.toggle') }}","_token":"{{ csrf_token() }}","entity_type":"{{ base64_encode(\App\Modules\HLMS\Entities\Lesson::class) }}","entity_id":"{{ $lesson->id }}"}'
                            class="btn-circle me-auto {{ $lesson->bookmarks()->where('user_id', '=', auth()->id())->exists() ? 'si-bookmark-plus' : 'si-bookmark-plus-r' }} "></button>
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
