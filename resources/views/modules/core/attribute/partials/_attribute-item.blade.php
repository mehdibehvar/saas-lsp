<div class="nestable" data-id="{{ $attribute->id }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable"
                 onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')">
                <div class="list-col lg">
                <span class="title fw-700">
                    {{ $attribute->name_fa }}</span>
                </div>
                <i class="separator si-chart-bar-r"></i>
                <div class="list-col sm">
                    <span class="title fw-700"> نوع : {{ $attribute->type?->toPersian() }}</span>
                </div>
                <div class="list-col md">
                    <span class="title fw-700"> موجودیت : {{ $attribute->entity?->toPersian() }}</span>
                </div>
            </div>
            @if($attribute->values()->count() > 0)
                <button class="row-icon btn-circle sm si-arrow-bottom-circle"
                        onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')">
                </button>
            @endif
            <button class="row-icon btn-circle sm si-plus-circle" data-jsc="footer.attribute-value-form"></button>
            <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></button>
            <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ route('core.attribute.delete', $attribute->id) }}","backurl":"{{ route('core.attribute.list') }}","header":"حذف فیلتر","message":"آیا قصد دارید این فیلتر را حذف کنید؟","btn":"حذف"}'></a>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش جامعه</h4>
                @relativeInclude('_attribute-form', ['attribute' => $attribute])
            </div>
        </div>
        <div class="footer attribute-value-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">افزودن مقدار فیلتر</h4>
                @relativeInclude('_attribute-value-form', [
                'attribute'=> $attribute,
                'value' => null,
                ])
            </div>
        </div>
    </div>

    @if($attribute->values()->count() > 0)
        @foreach($attribute->values as $child)
            @relativeInclude('_attribute-value-item', ['value' => $child,'attribute'=> $attribute])
        @endforeach
    @endif

</div>
