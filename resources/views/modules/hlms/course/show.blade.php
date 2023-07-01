@extends('layouts.base')
@section('title', 'مشاهده دوره '.$course['name_fa'])
@section('content')

    <div class="dash-content flex-column p-stable">
        <section class="transparent">
            <section class="min-h-fit no-header">
                <div class="header p-0 card-info">
                    <a href="" class="item active">
                        <i class="icon si-play-circle"></i>
                        <span class="title">مشاهده</span>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-text-block-r text-secondary-50"></i>
                        <span class="title">واژگان</span>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-bookmark-r text-secondary-50"></i>
                        <span class="title">بوکمارک‌ها</span>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-book-r text-secondary-50"></i>
                        <span class="title">مقالات</span>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-star-r text-secondary-50"></i>
                        <span class="title">امتیازات</span>
                    </a>
                    <a href="#" class="item">
                        <i class="icon si-comment-text-r text-secondary-50"></i>
                        <span class="title">نظرات</span>
                    </a>
                </div>
            </section>
            <section class="parent flex-row">
                <section class="parent" id="lesson_sections">

                    <section class="gap-0" style="margin-bottom: calc((var(--base-gutter) + var(--base-radius)) * -1);z-index: 1000;">
                        <div class="header py-2 padding-left pe-0 card-info position-relative bg-white">
                            <div class="item py-3">
                                <div class="title padding-x">
                                    <h3 class="t-title lg text-primary">{{ $lesson['name_fa'] }}</h3>
                                </div>
                            </div>
                            <div class="item me-auto">
                                <span class="title">۳ از ۵</span>
                            </div>
                            @php($mark = $lesson->bookmarks()->where('user_id', '=', auth()->id())->first())
                            @if($mark)
                                <button type="button" data-jsc="modal#action-modal"
                                        data-modal='{"action":"{{ route('core.bookmark.unmark', ['bookmark' => $mark->id]) }}","header":"حذف بوکمارک","message":"آیا می خواهید این درس را از لیست بوکمارک حذف کنید؟","btn":"حذف"}'
                                        class="btn-circle si-bookmark-plus"></button>
                            @else
                                <button type="button" data-jsc="modal#bookmark"
                                        class="btn-circle si-bookmark-plus-r"></button>
                            @endif
                        </div>
                    </section>
                    @foreach($sections as $section)
                        @relativeInclude('show-partials.section-content')
                    @endforeach

                </section>
                @relativeInclude('show-partials.accordion')
            </section>
        </section>
    </div>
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
