<div class="list-row">
    <div class="content">
        <div class="scrollable">
            {{--            <img class="avatar lg" src="<?=asset('img/demo/avatar').'/'.FAKER('avatar') ?>" alt="">--}}
            {{--<i class="icon {{ $product->icon_multi_color ?? FAKER('course_icon') }}" style="color: <?=COLOR_MAKER() ?>"></i>--}}
            @if($product->icon_multi_color)
                <img src="{{ $product->icon_multi_color }}" alt="{{ $product->title }}" class="avatar lg">
            @endif
            <div class="list-col lg">
                <small class="subtitle">{{ $product->mainTeacher()?->real_name }} ({{ $product->type->toPersian() }})
                </small>
                <span class="title">{{ $product->title }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <span class="title">{{ $product->enrollments_count_in_persian }} دانشجو</span>
                <span class="subtitle">
                    @if($product->price == 0)
                        رایگان
                    @else
                        {{ $product->main_price_in_persian }} تومان
                    @endif
                </span>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <span class="title">{{ to_persian($product->all_chapters_count) }} سرفصل
                    | {{ to_persian($product->chapters_count) }} منتشر شده
                </span>
                <span class="subtitle">{{ to_persian($product->all_items_count) }} جلسه
                    | {{ to_persian($product->items_count) }} منتشر شده
                </span>
            </div>
        </div>
        <?php /*=rand(1,50)%2==0 ? */ ?>
        <span class="title text-success d-none d-md-inline-flex">{{ $product->status->toPersian() }}</span>
        {{--        '<span class="title text-secondary-70 d-none d-md-inline-flex">در حال آماده سازی</span>' --}}
        <a target="_blank" href="" class="row-icon btn-circle sm si-eye"></a>
        <a target="_blank" href="{{ route('lms.product.catalogue-and-banner.form', $product->id) }}"
           class="row-icon btn-circle sm si-info"></a>
        <a target="_blank" href="{{ route('lms.product.edit', $product->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
        <a target="_blank" href="{{ route('lms.product.editor', $product->slug) }}"
           class="row-icon btn-circle sm si-fat-rows"></a>
    </div>
</div>
