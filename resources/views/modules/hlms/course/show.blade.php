@extends('layouts.base')
@section('title', 'مشاهده دوره')
@section('content')
    <div class="dash-content p-stable">
        @relativeInclude('show-partials.accordion')
        <section class="padding">
            <div class="header padding-bottom">
                <span class="t-title lg">{{ $lesson->name_fa }}</span>
                <button type="button" class="btn-circle me-auto si-bookmark-plus-r"></button>
            </div>
            <div class="content padding-x">
                {!! $lesson->sections->first()->content !!}

                <div class="list-row-simple mx-0 mt-4 mb-5 bg-primary-7">
                    <div class="row">
                        <div class="col-12">
                            <span class="t-title md">
                                <i class="si-question"></i>
                                <span> سوالات زیر را پاسخ دهید</span>
                            </span>
                        </div>
                        <div class="col-12">
                            <p class="t-text lh-lg">
                                حقیقت این است که تقریبا اغلب کسب و کارهای امروزی برای شروع نیاز به نیروی کار مسلط بر
                                برنامه نویسی دارند.
                            </p>
                            <div class="">
                                <textarea class="border-0" name="" rows="2"
                                          placeholder="پاسخ خود را اینجا بنویسید..."></textarea>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn-primary sm float-start">ارسال پاسخ</button>
                        </div>
                    </div>
                </div>

                <div class="list-row-simple mx-0 mt-5 d-flex align-items-center">
                    <div class="me-auto">
                        <button type="button" class="transparent float-end">
                            <span>رفتن به جلسه بعدی</span>
                            <i class="si-arrow-left-r"></i>
                        </button>
                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection
@section('footer')
    @include('Script::player-videojs')
@endsection
