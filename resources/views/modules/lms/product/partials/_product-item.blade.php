<div class="nestable">
    <div class="list-row sm grid">
    <div class="content">
        <div class="scrollable">
{{--            <img src="{{ !empty($product->icon_multi_color) ? $product->icon_multi_color : Vite::asset('resources/assets/img/product-icon.svg') }}"--}}
            <img src="{{ get_media_url($product->icon_multi_color, get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::ICON_MULTIPLE_COLOR)) }}"
                 alt="{{ $product->title }}" data-tooltip="آیدی: {{ to_persian($product->id) }}"
                 class="avatar lg border-radius-0">
            <div class="list-col lg">
                <small class="subtitle">{{ $product->main_teacher?->real_name }} ({{ $product->type->toPersian() }})
                </small>
                <span class="title">{{ $product->title }} ({{ to_persian(floor(($product->meta['attachment_duration_sum'] ?? 0) / 3600)) }} ساعت)</span>
            </div>
            <div class="separator"></div>
            <div class="list-col sm">
                <span class="title">{{ to_persian($product->enrollments_count) }} دانشجو</span>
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
                <span class="title">{{ to_persian($product->chapters_count) }} سرفصل
                    | {{ to_persian($product->published_chapters_count) }} منتشر شده
                </span>
                <span class="subtitle">{{ to_persian($product->items_count_without_chapters_and_headings) }} جلسه
                    | {{ to_persian($product->published_items_count_without_chapters_and_headings) }} منتشر شده
                </span>
            </div>
        </div>
        <span class="title text-success d-none d-md-inline-flex">{{ $product->status->toPersian() }}</span>
        {{--        '<span class="title text-secondary-70 d-none d-md-inline-flex">در حال آماده سازی</span>' --}}

        <a target="_blank" href="" class="row-icon btn-circle sm si-eye"></a>
        <span class="dropdown left rtl border-radius-50 d-block">
            <button class="row-icon btn-circle sm si-file-download-r"></button>
            <div class="menu lg p-2 gap-2">
                @relativeInclude('_excel-btns',['product' => $product])
            </div>
        </span>
        <a target="_blank" href="{{ safe_route('lms.product.catalogue-and-banner.form', $product->id) }}"
           class="row-icon btn-circle sm si-info"></a>
        <a target="_blank" data-tooltip="آثار"
           href="{{ safe_route('lms.opus.list', ['pi'=>$product->id, 'menu' => 'lms']) }}"
           class="row-icon btn-circle sm si-layers"></a>
        <a target="_blank" href="{{ safe_route('lms.product.edit', $product->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
        <a target="_blank" href="{{ safe_route('lms.product.editor', $product->slug) }}"
           class="row-icon btn-circle sm si-fat-rows"></a>
    </div>
</div>
</div>
