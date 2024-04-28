@extends('layouts.base')
@section('title', 'مشاهده دوره '.$course->name_fa)
@section('content')
    <div class="dash-content flex-column p-stable">
        <section class="transparent">
            @relativeInclude('partials.menu')
            <section class="parent flex-row">
                <section class="parent" id="lesson_sections">

                    <section class="gap-0"
                             style="margin-bottom: calc((var(--base-gutter) + var(--base-radius)) * -1);z-index: 1000;">
                        <div class="header py-2 padding-left pe-0 card-info position-relative bg-white">
                            <div class="item py-3">
                                <div class="title padding-x">
                                    <h3 class="t-title lg text-primary">{{ $lesson['name_fa'] }}</h3>
                                </div>
                            </div>
                            <div class="item me-auto">
                                <span class="title">۳ از ۵</span>
                            </div>
                            @if(($mark = $lesson->currentUserMarked(auth()->id())))
                                <button type="button" data-jsc="modal#action-modal"
                                        data-modal='{"action":"{{ safe_route('core.bookmark.unmark', ['bookmark' => $mark->id]) }}","header":"حذف بوکمارک","message":"آیا می خواهید این درس را از لیست بوکمارک حذف کنید؟","btn":"حذف"}'
                                        class="btn-circle si-bookmark-plus"></button>
                            @else
                                <button type="button" data-jsc="modal#bookmark"
                                        class="btn-circle si-bookmark-plus-r"></button>
                            @endif
                        </div>
                    </section>

                    @foreach($sections as $section)
                        @relativeInclude('partials._show-section-content')
                    @endforeach

                </section>
                @relativeInclude('partials._show-accordion')
            </section>
        </section>
    </div>
@endsection

@section('modals')
    @include('Component::action-modal')
    <div class="modal md" id="bookmark" style="display: none;">
        @relativeInclude('partials._bookmark-form')
    </div>

    <form method="POST" class="modal sm" id="next_section"
          action="{{ safe_route('hlms.completedSection', ['course' => $course->slug, 'section' => $section->id]) }}"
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
@section('footer')
    <script type="module">
        $(document).ready(function () {
            $('p').each(function () {
                const _this = $(this);
                if (_this.html().replace(/\s|&nbsp;/g, '').length === 0)
                    _this.remove();
            });
        });
    </script>
@endsection
