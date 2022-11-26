<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}" alt="<?=FAKER('full_name') ?>">
            <div class="list-col">
                <span class="title"><?=FAKER('full_name') ?></span>
                <small class="subtitle"><?=FAKER('mobile') ?></small>
            </div>
            <div class="separator si-receipt d-none d-lg-flex"></div>
            <div class="list-col">
                <span class="title"><?=FAKER('course') ?></span>
                <small class="subtitle"><span class="text-primary">نقدی</span><?=FAKER('price').' میلیون تومان' ?></small>
            </div>
        </div>
        <span class="title d-none d-xl-flex">منقضی شده</span>
        <a href="" class="row-icon btn-circle sm si-book-open"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card"></a>
        <a href="" class="row-icon btn-circle sm si-info"></a>
    </div>
</div>
