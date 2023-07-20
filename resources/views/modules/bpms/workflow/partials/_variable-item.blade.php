<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $variable->name_fa }}</span>
                <small class="subtitle">{{ $variable->name_en }}</small>
            </div>
        </div>
        <div class="list-col sm fs-13">{{ $variable->type->toPersian() }}</div>
        <div class="d-flex align-items-center">
            <span data-jsc="footer.edit-form" data-tooltip="ویرایش" class="row-icon btn-circle sm si-edit-3"></span>
            <span data-jsc="footer.info" class="row-icon btn-circle sm si-info"></span>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.variable.delete', ['workflow' => $workflow->id, 'variable' => $variable->id]) }}","header":"حذف متغیر","message":"آیا قصد دارید این متغیر را حذف کنید؟","btn":"حذف"}'></span>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش متغیر</h4>
            @relativeInclude('_variable-form', ['variable' => $variable])
        </div>
    </div>

    <div class="footer info" style="display: none;">
        <div class="mt-3">
            <p class="ltr">Validation: {{ $variable->validation }}</p>
            <h4>توضیحات</h4>
            <p class="ltr">{!! $variable->description !!}</p>
        </div>
    </div>
</div>
