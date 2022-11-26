<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="<?=FAKER('full_name') ?>">
            <div class="list-col">
                <span class="title"><?=FAKER('full_name') ?></span>
                <small class="subtitle">ثبت نام در <?=FAKER('date') ?></small>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="title">نقش کاربری:</span>
                <small class="subtitle"><?=FAKER('role') ?></small>
            </div>
            <div class="list-col">
                <span class="title"><?=FAKER('mobile') ?></span>
                <small class="subtitle"><?=FAKER('email') ?></small>
            </div>
            <div class="list-col">
                <small class="title">seo</small>
                <small class="subtitle">google</small>
            </div>
        </div>
        <a href="" class="row-icon btn-circle sm si-user-arrow-right" title="<?='ورود به اکانت '.FAKER('full_name') ?>"></a>
        <a href="" class="row-icon btn-circle sm si-credit-card"></a>
        <a href="" class="row-icon btn-circle sm si-shield-check"></a>
        <a href="" class="row-icon btn-circle sm si-edit-3"></a>
    </div>
</div>
