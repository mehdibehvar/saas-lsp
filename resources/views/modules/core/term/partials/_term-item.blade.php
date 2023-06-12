<div class="list-row type-text post approved hover-action">
    <div class="content">
        <input type="checkbox" name="" class="ms-4">
        <div class="list-col lg flex-grow-1">
            <a href="#" class="title">{{ $term->name_fa }}</a>
            <span class="subtitle">{{ $term->slug }}</span>
            <div class="options ha-show">
                <a href="{{ route('core.term.edit', $term->id) }}">ویرایش</a>
                <a class="text-danger-dark hoverable" data-jsc="ajax-request"
                   data-ajax='{"route": "{{ route('core.term.delete', $term->id) }}","_token":"{{ csrf_token() }}"}'
                   data-after-success="refresh">حذف تنها</a>
                <a class="text-danger hoverable" data-jsc="ajax-request"
                   data-ajax='{"route": "{{ route('core.term.delete', $term->id) }}","_token":"{{ csrf_token() }}","deleteChildren":"true"}'
                   data-after-success="refresh">حذف با زیرمجموعه</a>
                <a href="#">پیش‌نمایش</a>
            </div>
        </div>
        <div class="list-col sm align-items-center">
            <a href="#" class="subtitle">{{ $term->term->name_fa ?? 'ندارد' }}</a>
        </div>
        <div class="list-col align-items-center md">
            <span class="subtitle">{{ $term->module->toPersian() }}</span>
        </div>
        <div class="list-col xs align-items-center me-auto">
            <a href="#"
               class="badge-message after-none">{{ \App\Core\General\Utilities\Lang::toPersian($term->posts->count()) }}</a>
        </div>
        @if(request()->get('module') == 'shop')
            <div class="list-col xs align-items-center me-auto">
                <a href="{{ route('core.attribute.list', ['entity' => 'shop_product', 'category_id' => $term->id, 'menu' => 'shop']) }}"
                   class="badge-message after-none icon si-filter-2-r"></a>
            </div>
        @endif
    </div>
</div>
