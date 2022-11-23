@extends('app.default.layout.base')
@section('title', 'مدرسین')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                @include('app.default.components.general.search-box', ['parent_class' => 'col-lg-3 col-sm-5 col-12','input_class' => ''])
            </div>
            <div class="content">
                <div class="list-row active">
                    <div class="content">
                        <div class="scrollable">
                            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
                            <div class="list-col">
                                <small class="subtitle">مدرس</small>
                                <span class="title"><?=FAKER('full_name') ?></span>
                            </div>
                            <div class="separator"></div>
                            <div class="list-col">
                                <small class="subtitle">موبایل</small>
                                <span class="title"><?=FAKER('mobile') ?></span>
                            </div>
                            <div class="list-col">
                                <small class="subtitle">ایمیل</small>
                                <span class="title"><?=FAKER('email') ?></span>
                            </div>
                        </div>
                        <a href="" class="row-icon active btn-circle sm si-edit-3"></a>
                    </div>
                    <div class="footer active">
                        <form class="card-inline row ajax-form" method="post" action="/app/teacher/21/update-info">
                            <div class="col-12">
                                <span class="card-title">ویرایش مدرس :</span>
                            </div>
                            <div class="col-xl-3 col-sm-4 mt-3 mt-sm-0">
                                <div class="input">
                                    <input type="text" name="display_name" value="<?=FAKER('full_name') ?>">
                                    <label>نام مدرس</label>
                                </div>
                            </div>
                            <div class="col-xl-3 col-sm-4 mt-2 mt-sm-0">
                                <div class="input">
                                    <input type="text" name="user_login" class="ltr" value="Loghman Avand">
                                    <label>اسلاگ (نام کاربری انگلیسی)</label>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-3">
                                <button class="btn-primary w-100">ذخیره</button>
                            </div>
                        </form>
                    </div>
                </div>
                <?php for($i=1;$i<=9;$i++): ?>
                @include('app.default.module.lms.teachers.partials._teacher-item')
                <?php endfor; ?>
            </div>
        </section>
    </div>
@endsection
@section('footer')
@endsection
