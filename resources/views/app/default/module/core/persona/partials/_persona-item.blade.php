<div class="list-row hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-4">
        <div class="scrollable">
            <img class="avatar lg" src="<?= app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="<?=FAKER('full_name') ?>">
            <div class="list-col md">
                <span class="title"><?= FAKER('full_name') ?></span>
            </div>
            <div class="separator d-none d-md-flex <?=rand(0,100) % 2 == 0 ? 'si-shield-check text-success' : 'si-shield' ?>"></div>
            <div class="list-col lg d-none d-md-flex">
                <span class="subtitle"><?=FAKER('article') ?></span>
            </div>
        </div>
        <span class="subtitle" title="<?= PERSIAN_NUMBER(rand(1,40)).' سوال ۴ گزینه‌ای' ?>"><?= PERSIAN_NUMBER(rand(10,40)) ?><i class="si-elements-2"></i></span>
        <span class="subtitle" title="<?= PERSIAN_NUMBER(rand(1,40)).' سوال تشریحی' ?>"><?= PERSIAN_NUMBER(rand(10,40)) ?><i class="si-chart-bar"></i></span>
        <a href="" class="row-icon ha-show btn-circle sm si-eye" title="مشاهده نتایج"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-question" title="سوالات"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-trash"></a>
        <a href="" class="row-icon ha-show btn-circle sm si-edit-3"></a>
    </div>
</div>
