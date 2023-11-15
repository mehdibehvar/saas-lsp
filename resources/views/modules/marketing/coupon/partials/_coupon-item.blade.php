<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ Vite::asset('resources/assets/img/demo/avatar').'/'.FAKER('avatar') }}" alt="<?=FAKER('full_name') ?>">
            <div class="list-col">
                <span class="title"><?=FAKER('coupon_code') ?></span>
                <small class="subtitle">منقضی شده در <?=FAKER('date') ?></small>
            </div>
            <div class="separator si-procent-circle d-none d-lg-flex"></div>
            <div class="list-col">
                <small class="subtitle"><span><?='ظرفیت: '.rand(1,4) ?></span><span class="text-success">۱ نفر باقی مانده</span></small>
                <span class="title"><?=FAKER('price').' تومان' ?></span>
            </div>
            <div class="list-col">
                <small class="subtitle">حداقل مبلغ سفارش</small>
                <span class="title"><?=FAKER('price').' تومان' ?></span>
            </div>
            <div class="list-col lg">
                <small class="subtitle"><?=rand(1,4).' استفاده ('.FAKER('course').')' ?></small>
                <span class="title"><?=FAKER('price').' تومان فروش' ?></span>
            </div>
        </div>
        <span class="title text-danger d-none d-md-flex">منقضی شده</span>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
