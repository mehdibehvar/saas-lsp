<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img class="avatar lg" src="<?=asset('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="">
            <i class="icon <?=FAKER('course_icon')?>" style="color: <?=COLOR_MAKER() ?>"></i>
            <div class="list-col lg">
                <small class="subtitle">{{ $product->mainTeacher()?->real_name }}</small>
                <span class="title">{{ $product->title }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <span class="title">{{ $product->enrollments_count_in_persian }} دانشجو</span>
            </div>
            <div class="list-col">
                <span class="title">{{ $product->main_price_in_persian }} تومان</span>
            </div>
            <div class="list-col sm">
                <span class="title"><?= PERSIAN_NUMBER(rand(0, 4)) . ' پلن پرداخت' ?></span>
            </div>
        </div>
        <?php /*=rand(1,50)%2==0 ? */ ?>
        <span class="title text-success d-none d-md-inline-flex">{{ $product->status->toPersian() }}</span>
        {{--        '<span class="title text-secondary-70 d-none d-md-inline-flex">در حال آماده سازی</span>' --}}
        <a target="_blank" href="" class="row-icon btn-circle sm si-eye"></a>
        <a target="_blank" href="{{ route('lms.product.catalogue-and-banner.form', $product->id) }}"
           class="row-icon btn-circle sm si-inbox-out"></a>
        <a target="_blank" href="{{ route('lms.product.edit', $product->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
        <a target="_blank" href="{{ route('lms.product.editor', $product->slug) }}"
           class="row-icon btn-circle sm si-playlist-plus-r"></a>
    </div>
</div>
