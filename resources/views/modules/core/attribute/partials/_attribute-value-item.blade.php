<div class="nestable" data-id="{{$value->id }}">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable"
                 onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')">
                <div class="list-col lg">
                <span class="title fw-700">
                    {{ $value->value_fa }} | {{ $value->value_en }}</span>
                </div>
            </div>
            <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-value-form"></button>
            <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('core.attribute.value.delete', $value->id) }}","backurl":"{{ safe_route('core.attribute.list',['entity'=> request('entity'),'category_id'=> request('category_id')]) }}","header":"حذف مقدار","message":"آیا قصد دارید این مقدار را حذف کنید؟","btn":"حذف"}'></a>
        </div>
        <div class="footer edit-value-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش</h4>
                @relativeInclude('_attribute-value-form', ['value' => $value])
            </div>
        </div>
    </div>

</div>
