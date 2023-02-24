@extends('app.default.layout.base')
@section('title', 'ویرایش نمرات '.FAKER('quiz'))
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-edit-3"></i>
                    <div class="text">
                        <span class="title">{{ 'ویرایش نمرات '.FAKER('quiz') }}</span>
                    </div>
                </div>
            </div>
            <form class="content ajax-form" method="post" action="<?= site_url('/app/product/save') ?>">
                @for($i=1;$i<=20;$i++)
                    @relativeInclude('partials._quiz-item')
                @endfor
                <div class="list-row">
                    <div class="content">
                        <span class="title md text-primary me-auto">ثبت نمره برای تمامی سوالات</span>
                        <div class="list-col ms">
                            <div class="input-group primary bg-white">
                                <span class="max-w-fit badge-primary-light">۵</span>
                                <input type="range" min="1" max="100" value="0">
                            </div>
                        </div>
                        <span class="row-icon btn-circle sm si-trash"
                              title="حذف نمرات داده شده برای تمام سوالات"></span>
                    </div>
                </div>
                <button class="btn-primary ms-4 me-auto px-5" type="submit">ذخیره</button>
            </form>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    @include('AppScript::tooltip')
@endsection
