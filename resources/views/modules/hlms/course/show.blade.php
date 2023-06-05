@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content p-stable">
        @relativeInclude('show-partials.accordion')
        <section class="transparent" id="lesson_sections">
            <section class="transparent">
                <div class="header p-0 bg-transparent">
                    <span class="t-title lg">{{ $lesson->name_fa }}</span>
                    @php($mark = $lesson->bookmarks()->where('user_id', '=', auth()->id())->first())
                    @if($mark)
                        <button type="button" data-jsc="modal#action-modal"
                                data-modal='{"action":"{{ route('core.bookmark.unmark', ['bookmark' => $mark->id]) }}","header":"حذف بوکمارک","message":"آیا می خواهید این درس را از لیست بوکمارک حذف کنید؟","btn":"حذف"}'
                                class="btn-circle me-auto si-bookmark-plus"></button>
                    @else
                        <button type="button" data-jsc="modal#bookmark"
                                class="btn-circle me-auto si-bookmark-plus-r"></button>
                    @endif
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
    @include('Component::action-modal')
    <form method="POST" class="modal md" id="bookmark" action="{{ route('core.bookmark.mark') }}"
          data-jsc="ajax-form" data-after-success="refresh" style="display: none;">
        @csrf
        <input type="hidden" name="entity_type" value="{{ base64_encode(\App\Modules\HLMS\Entities\Lesson::class) }}">
        <input type="hidden" name="entity_id" value="{{ $lesson->id }}">

        <div class="card mb-0">
            <div class="header">
                <i class="icon si-plus-square"></i>
                <span>افزودن این درس به لیست بوکمارک</span>
                <i class="close si-cross-r"></i>
            </div>
            <div class="content">
                <label for="note">یادداشت</label>
                <textarea rows="2" id="note" name="note"></textarea>
            </div>
            <div class="footer">
                <button class="btn-primary">ذخیره</button>
            </div>
        </div>

    </form>
    <form method="POST" class="modal sm" id="next_section"
          action="{{ route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id]) }}"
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
