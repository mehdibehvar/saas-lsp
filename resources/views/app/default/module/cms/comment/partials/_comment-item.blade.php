<?php rand(1,100) % 2 == 0 ? $pending = 1 : $pending = 0 ?>
<div class="list-row type-text comment approved hover-action <?=$pending == 1 ? 'bg-warning-5' : '' ?>">
    <div class="content flex-wrap">
        <?=$pending == 1 ? '<span class="status bg-warning"></span>' : '' ?>
        <input type="checkbox" name="" class="ms-3 ms-sm-4">
        <img class="avatar lg position-sm-absolute start-pos-8" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" title="<?= rand(100,200).'.'.rand(40,90).'.'.rand(100,200).'.'.rand(100,200)?>">
        <div class="list-col md">
            <span class="title"><?= FAKER('full_name') ?> <small class="microtitle pe-1"><?= '('.FAKER('date').')' ?></small></span>
            <a href="#" class="subtitle text-primary-dark"><?= FAKER('email') ?></a>
        </div>
        <div class="list-col flex-grow-1 pe-4 me-2 pe-sm-0 me-sm-0">
            <a href="#" class="subtitle text-primary-dark truncate d-block"><i class="si-chart-bar text-primary-dark ps-2 top-pos-3 position-relative"></i><?= FAKER('article') ?></a>
            <p class="subtitle"><?= FAKER('comment') ?></p>
            <div class="options ha-show">
                <a class="text-warning-dark" href="#">نپذیرفتن</a>
                <a href="#">پاسخ</a>
                <a href="#">ویرایش</a>
                <a class="text-danger-dark" href="#">جفنگ</a>
                <a class="text-danger-dark" href="#">زباله‌دان</a>
            </div>
        </div>
    </div>
</div>
