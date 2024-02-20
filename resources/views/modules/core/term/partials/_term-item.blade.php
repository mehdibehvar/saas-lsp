<div class="nestable">
    <div class="list-row sm grid">
        <div class="content {{ $term->terms->count() > 0 ? 'nestable-collapse-toggle' : '' }}">
            <div class="scrollable">
                <div class="list-col md d-flex">
                    <div class="title fw-700">
                        <span>
                            <div class="md">{{ $term->name_fa }}</div>
                            <small class="subtitle">{{ $term->name_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col sm fs-14 fw-700 text-secondary">
                    <span class="text-secondary-20">انتخاب محصول: </span>
                    {{ $term->module->toPersian() }}
                </div>
                <i class="separator"></i>
                @if($term->relation_children_count !== null)
                    <div
                        class="list-col md fs-14 fw-700 text-secondary">
                        <span class="text-secondary-20">تعداد آیتم ها : </span>
                        <a class="text-primary" href="{{$term->relation_children_link}}">
                            {{ $term->relation_children_count }}
                            آیتم </a>
                    </div>
                @endif
            </div>
            @if($term->terms->count() > 0)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle" data-tooltip="فرزندها"></button>
            @endif
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form" data-tooltip="ویرایش"></span>
                <span class="row-icon btn-circle sm si-info" data-jsc="footer.info" data-tooltip="توضیحات"></span>
                @if(request()->get('module') == 'shop' && request()->get('type') == 'category')
                    <a href="{{ route('core.attribute.list', ['entity' => 'shop_product', 'category_id' => $term->id, 'menu' => 'shop','template'=> 'attribute']) }}"
                       class="row-icon btn-circle sm si-filter-2" data-tooltip="ویژگی‌ها"></a>
                    <a href="{{ route('core.attribute.list', ['entity' => 'shop_product', 'category_id' => $term->id, 'menu' => 'shop','template'=> 'additive']) }}"
                       class="row-icon btn-circle sm si-filter-r" data-tooltip="افزودنی ها"></a>
                @endif
                <a href="" class="row-icon ha-show btn-circle sm si-trash-2" data-tooltip="حدف با زیرمجموعه ها"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.term.delete', $term->id) }}","header":"حذف دسته/برچسب","deleteChildren":"true", "message":"آیا قصد دارید این دسته/برچسب را با تمام زیرمجموعه هایش حذف کنید؟","btn":"حذف با زیرمجموعه"}'>
                </a>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف تنها"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.term.delete', $term->id) }}","header":"حذف دسته/برچسب","message":"آیا قصد دارید این دسته/برچسب را حذف کنید؟","btn":"حذف"}'>
                </a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش دسته/برچسب</h4>
                @relativeInclude('_term-form', compact('term'))
            </div>
        </div>
        <div class="footer info" style="display: none;">
            <div class="mt-3">{!! $term->content !!}</div>
        </div>
    </div>
    @if($terms->where('parent_id', $term->id)->count() > 0)
        @foreach($terms->where('parent_id', $term->id) as $child)
            @relativeInclude('_term-item', ['term' => $child])
        @endforeach
    @endif
</div>
