@extends('app.default.layout.base')
@section('title', 'منتورها')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-lg-3 col-sm-5 col-10','input_class' => ''])
                <div class="col-2 ltr me-auto">
                    <a href="" class="btn-circle sm si-plus-square"></a>
                </div>
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
                            <div class="list-col">
                                <small class="subtitle">منتور</small>
                                <span class="title"><?=FAKER('full_name') ?></span>
                            </div>
                            <div class="separator"></div>
                            <div class="list-col sm">
                                <small class="subtitle">موبایل</small>
                                <span class="title"><?=FAKER('mobile') ?></span>
                            </div>
                            <div class="list-col">
                                <small class="subtitle">ایمیل</small>
                                <span class="title"><?=FAKER('email') ?></span>
                            </div>
                            <div class="list-col sm">
                                <small class="subtitle">سطح</small>
                                <span class="title">Medior</span>
                            </div>
                            <div class="list-col">
                                <small class="subtitle">دوره</small>
                                <span class="title"><?=FAKER('course') ?></span>
                            </div>
                        </div>
                        <span class="title text-success d-none d-md-flex">دستیار استاد</span>
                        <a href="" class="row-icon active btn-circle sm si-edit-3"></a>
                    </div>
                    <div class="footer active">
                        <form class="card-inline row ajax-form" method="post" action="/app/mentors/3/changeLevel">
                            <div class="col-xl-2 col-md-3">
                                <span class="card-title">سطح منتور</span>
                            </div>
                            <div class="col-xl-2 col-md-3 col-8">
                                <select name="" id="">
                                    <option>Junior</option>
                                    <option>Medior</option>
                                    <option>Senior</option>
                                </select>
                            </div>
                            <div class="col-xl-1 col-md-2 col-4">
                                <button class="btn-primary w-100">ذخیره</button>
                            </div>
                        </form>
                        <form class="card-inline row ajax-form" method="post" action="/app/mentors/3/setAssistant">
                            <div class="col-xl-2 col-md-4">
                                <span class="card-title">وضعیت دستیاری استاد</span>
                            </div>
                            <div class="col-md-6 col-sm-8">
                                <label class="ms-4">
                                    <input type="radio" name="is_assistant" value="1" checked="">
                                    دستیار استاد هست
                                </label>
                                <label>
                                    <input type="radio" name="is_assistant" value="0">
                                    دستیار استاد نیست
                                </label>
                            </div>
                            <div class="col-xl-1 col-md-2 col-sm-4">
                                <button class="btn-primary w-100">ذخیره</button>
                            </div>
                        </form>
                        <form class="card-inline row ajax-form" method="post" action="/app/mentors/3/delete">
                            <div class="col-xl-2 col-sm-4">
                                <span class="card-title">حذف از منتورهای دوره</span>
                            </div>
                            <div class="col-xl-2 col-sm-3 col-4">
                                <select name="" id="">
                                    <option>بله</option>
                                    <option>خیر</option>
                                </select>
                            </div>
                            <div class="col-xxl-2 col-xl-3 col-sm-4 col-8">
                                <button class="btn-danger w-100">
                                    <i class="si-trash-r"></i>
                                    حذف منتور از دوره
                                </button>
                            </div>
                        </form>
                        <form class="card-inline row ajax-form" method="post" action="/app/mentors/3/update-user-login">
                            <div class="col-xl-2 col-sm-4">
                                <span class="card-title">تغیر نام کاربری</span>
                            </div>
                            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-5 col-8">
                                <div class="input">
                                    <input type="text" name="user_login" class="ltr" value="amir.salehi">
                                    <label>نام کاربری</label>
                                </div>
                            </div>
                            <div class="col-xl-1 col-md-2 col-sm-3 col-4">
                                <button class="btn-primary w-100">ذخیره</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php for($i=1;$i<=9;$i++): ?>
                @include('app.default.module.lms.mentors.partials._mentor-item')
                <?php endfor; ?>
            </div>
        </section>
    </div>
@endsection
@section('modals')
    @include('app.default.module.lms.mentors.partials._modal-add')
@endsection
@section('footer')
    @include('app.default.scripts.magic-suggest')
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
