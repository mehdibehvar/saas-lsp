<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
            <div class="list-col">
                <span class="title"><?=FAKER('full_name') ?></span>
                <small class="subtitle"><?=FAKER('email') ?></small>
            </div>
            <div class="list-col">
                <span class="title">موبایل</span>
                <small class="subtitle"><?=FAKER('mobile') ?></small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="subtitle">ثبت نام رایگان (نقدی:۰ تومان)</span>
                <small class="title"><?=FAKER('course') ?></small>
            </div>
            <div class="list-col">
                <small class="subtitle">seo:google</small>
                <small class="title"><?=FAKER('date') ?></small>
            </div>
        </div>
        @include('app.default.components.general.progress-circle', ['percent' => rand(1,100)])
        <span class="title text-success d-none d-md-flex">فعال</span>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="<?='ورود به اکانت '.FAKER('full_name') ?>"></a>
        <a href="" class="row-icon btn-circle sm si-info"></a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
