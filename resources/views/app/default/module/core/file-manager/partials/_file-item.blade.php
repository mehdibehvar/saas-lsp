<div class="list-row type-text hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-3 ms-sm-4">
        <img class="lg" src="<?= app_asset_url('img/demo/article').'/'.($i+1).'.png' ?>" alt="">
        <div class="list-col flex-grow-1">
            <a href="#" class="title text-primary-dark"><?= FAKER('cat_slug') ?></a>
            <span class="subtitle"><?= FAKER('cat_slug').',jpg' ?></span>
            <div class="options ha-show">
                <a href="#">
                    <i class="si-copy-r"></i>
                    کپی
                </a>
                <a href="#">ویرایش</a>
                <a class="text-danger-dark" href="#">پاک کردن برای همیشه</a>
                <a href="#">نمایش</a>
            </div>
        </div>
        <div class="list-col md">
            <a href="#" class="subtitle text-primary-dark"><?= FAKER('article') ?></a>
        </div>
        <div class="list-col sm align-items-center">
            <a href="#" class="subtitle text-primary-dark">
                <?=rand(1,100) % 2 == 0 ? '-' : '<a href="#" class="badge-message">'.PERSIAN_NUMBER(rand(1,100)).'</a>' ?>
            </a>
        </div>
        <div class="list-col align-items-end">
            <span class="subtitle"><?= FAKER('date') ?></span>
            <a href="#" class="subtitle text-primary-dark"><?= 'توسط: '.FAKER('full_name') ?></a>
        </div>
    </div>
</div>
