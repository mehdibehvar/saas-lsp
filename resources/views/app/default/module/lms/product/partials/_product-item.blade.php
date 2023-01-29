<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="<?=app_asset_url('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="">
            <i class="icon <?=FAKER('course_icon')?>" style="color: <?=COLOR_MAKER() ?>"></i>
            <div class="list-col lg">
                <small class="subtitle"><?=FAKER('full_name') ?></small>
                <span class="title"><?=FAKER('course') ?></span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <span class="title"><?=PERSIAN_NUMBER(rand(20,10000)).' دانشجو' ?></span>
            </div>
            <div class="list-col">
                <span class="title"><?=FAKER('price').' تومان' ?></span>
            </div>
            <div class="list-col sm">
                <span class="title"><?=PERSIAN_NUMBER(rand(0,4)).' پلن پرداخت' ?></span>
            </div>
        </div>

        <?=rand(1,50)%2==0 ? '<span class="title text-success d-none d-md-inline-flex">تکمیل شده</span>' : '<span class="title text-secondary-70 d-none d-md-inline-flex">در حال آماده سازی</span>' ?>
        <a target="_blank" href="" class="row-icon btn-circle sm si-eye"></a>
        <a target="_blank" href="{{ route('lms.product.payment.plans', $product->slug) }}" class="row-icon btn-circle sm si-dollar-circle"></a>
        <a target="_blank" href="{{ route('lms.product.edit', rand(1,100)) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a target="_blank" href="{{ route('lms.product.editor', rand(1,100)) }}" class="row-icon btn-circle sm si-fat-rows"></a>
    </div>
</div>
