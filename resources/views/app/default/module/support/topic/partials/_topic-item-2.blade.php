<a href="{{ route('support-topic-single', rand(1,100)) }}" class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="info resolved">
                <span class="title"><?=PERSIAN_NUMBER(rand(1,6)) ?></span>
                <span class="subtitle">پاسخ</span>
            </div>
            <div class="list-col full">
                <span class="title md"><?= FAKER('question') ?></span>
                <small class="subtitle"><img class="avatar sm d-none d-sm-inline" title="<?= FAKER('full_name') ?>" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}"><?= FAKER('course') ?></small>
            </div>
        </div>
        <span class="subtitle d-none d-lg-flex" title="<?= 'آخرین پاسخ توسط ' . FAKER('full_name') ?>">
                            <?= FAKER('date') ?>
                            <img class="avatar sm left" src="{{ app_asset_url('img/demo/avatar').'/'.FAKER('avatar') }}">
                        </span>
        <div class="list-col ltr md-fit">
                            <span class="badge-primary-light w-md-100 w-fit">
                                <i class="si-email py-2 py-md-0"></i>
                                <span class="d-none d-md-inline">پاسخ داده‌شده</span>
                            </span>
        </div>
    </div>
</a>
