<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="{{ FAKER('full_name') }}">
            <div class="list-col">
                <span class="title text-primary"><?=FAKER('task_type') ?></span>
                <small class="subtitle"><?=FAKER('course') ?></small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="title"><i class="si-check-circle text-primary"></i><?=FAKER('full_name') ?></span>
                <small class="subtitle"><?=FAKER('email') ?></small>
                <a href="tell:<?=FAKER('mobile') ?>" class="subtitle"><?=FAKER('mobile') ?></a>
            </div>
            <div class="list-col lg">
                <span class="title">سبد رها شده <span class="badge-primary sm">الویت متوسط</span></span>
                <small class="subtitle"><?='سبد خرید نقدی با مبلغ '.FAKER('price').' تومان' ?></small>
            </div>
        </div>
        <div class="list-col d-none d-lg-flex">
            <small class="subtitle">پیگیری بعدی</small>
            <span class="title text-danger">یک هفته عقب افتاده</span>
        </div>
        <span class="title d-none d-md-flex" title="آخرین پیگیری: ۳ هفته پیش">سرنخ</span>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card">
            <span class="badge xs">۱۲</span>
        </a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="" class="row-icon btn-circle sm si-phone">
            <span class="badge xs">۱۲</span>
        </a>
    </div>
</div>
