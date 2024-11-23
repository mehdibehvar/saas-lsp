<div class="nestable">
    <div class="list-row sm grid">
        @php $hasChildren = $term->children->count() > 0 ?? false @endphp
        <div class="content {{ $term->children->count() > 0 ? 'nestable-collapse-toggle' : '' }}">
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
                        <a class="text-primary" onclick="event.stopPropagation()"
                           href="{{$term->relation_children_link}}">
                            {{ $term->relation_children_count }}
                            آیتم </a>
                    </div>
                @endif
            </div>
            @if($hasChildren)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle" data-tooltip="فرزندها"></button>
            @endif
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form" data-tooltip="ویرایش"></span>
                @if(in_array(request('module'),['shop','portfolio']) && request('type') == 'category')
                    <a href="{{ safe_route('core.attribute.list', ['entity' => request('module'), 'category_id' => $term->id, 'menu' => request('module'),'template'=> 'attribute']) }}"
                       class="row-icon btn-circle sm si-filter-2" data-tooltip="ویژگی‌ها"></a>
                    <a href="{{ safe_route('core.attribute.list', ['entity' => request('module'), 'category_id' => $term->id, 'menu' => request('module'),'template'=> 'additive']) }}"
                       class="row-icon btn-circle sm si-filter-r" data-tooltip="افزودنی ها"></a>
                @endif
                <a href="" class="row-icon ha-show btn-circle sm si-trash-2" data-tooltip="حدف با زیرمجموعه ها"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('core.term.delete', $term->id) }}","header":"حذف دسته/برچسب","deleteChildren":"true", "message":"آیا قصد دارید این دسته/برچسب را با تمام زیرمجموعه هایش حذف کنید؟","btn":"حذف با زیرمجموعه"}'>
                </a>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف تنها"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('core.term.delete', $term->id) }}","header":"حذف دسته/برچسب","message":"آیا قصد دارید این دسته/برچسب را حذف کنید؟","btn":"حذف"}'>
                </a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش دسته/برچسب</h4>
                @relativeInclude('_term-form', compact('term'))
            </div>
        </div>
    </div>
    @if($hasChildren)
        @php
            $parent = ['id' =>$term->id, 'name_fa' =>$term->name_fa ]
        @endphp
        @foreach($term->children as $child)
            @relativeInclude('_term-item', ['term' => $child, 'parent' => $parent])
        @endforeach
    @endif
</div>
