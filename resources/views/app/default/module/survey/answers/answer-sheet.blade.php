@extends('app.default.layout.base')
@section('title', 'پاسخنامه '.FAKER('full_name'))
@section('content')
    <div class="dash-content">
        <section>
            <div class="header">
                <span class="title">لیست سوالات و پاسخ ها :</span>
            </div>
            <div class="content padding-x">
                <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3">
                    {{ PERSIAN_NUMBER(1).') '. 'نام شما' }}
                </h3>
                <span>{{ FAKER('full_name') }}</span>
                <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3">
                    {{ PERSIAN_NUMBER(2).') '. 'در مورد خودت بیشتر بنویس' }}
                </h3>
                <div class="editor" name="description"></div>
                <h3 class="question fw-700 fs-20 mt-4 mb-3 pt-3">
                    {{ PERSIAN_NUMBER(3).') '. 'به چه حوزه‌ای علاقه مندی ؟' }}
                </h3>
                <div>
                    <label class="ms-4">
                        <input type="radio"> فرانت‌اند
                    </label>
                    <label class="ms-4">
                        <input type="radio"> بک‌اند
                    </label>
                    <label class="ms-4">
                        <input type="radio"> طراحی رابط کاربری
                    </label>
                </div>
            </div>
        </section>
        <section class="sm parent">
            <section>
                <div class="header">
                    <span class="title"><img class="avatar lg ms-2" style="z-index: 10" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>"> {{ 'اطلاعات پاسخنامه '.FAKER('full_name') }}</span>
                </div>
                <div class="content">
                    <div class="list inline p-sm">
                    <span>
                        <i class="si-list-ordered-r"></i>
                        تعداد
                        <span class="info">{{ PERSIAN_NUMBER(rand(1,50)) }}</span>
                    </span>
                        <span>
                        <i class="si-star-r"></i>
                        نمره
                        <span class="info">{{ PERSIAN_NUMBER(rand(1,50)).' از '.PERSIAN_NUMBER(100) }}</span>
                    </span>
                        <span>
                        <i class="si-calendar-note-r"></i> تاریخ شروع
                        <span class="info">{{ FAKER('date') }}</span>
                    </span>
                        <span>
                        <i class="si-calendar-note-r"></i>
                        تاریخ پایان
                        <span class="info">{{ FAKER('date') }}</span>
                    </span>
                    </div>
                </div>
            </section>
            <section>
                <div class="header">
                    <span class="title">کاندیداهای پیشنهادی :</span>
                </div>
                <div class="content">
                    <div class="list hoverable-list p-xs t-sm scrollable" style="max-height: 250px;">
                        @for($i=0;$i<=rand(3,6);$i++)
                            <label>
                                <input type="checkbox" name="" value="1" checked="checked">
                                <span class="fw-700">{{ FAKER('course') }}</span>
                            </label>
                        @endfor
                    </div>
                </div>
            </section>
        </section>
    </div>
@endsection
@section('footer')
    @include('AppScript::quill-editor-multiple')
@endsection
