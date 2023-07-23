<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col lg">
                    <span class="title fw-700">{{ $state->name_fa }}</span>
                    <span class="subtitle">{{ $state->name_en }}</span>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col sm fs-13 {{ $state->position->toClass() }}">{{ $state->position->toPersian() }}</div>
            </div>

            <label class="btn btn-rounded  sm ms-2">
                <input type="checkbox" name="is_active" data-jsc="ajax-request-onChange"
                       data-ajax='{"route":"{{ route('bpms.state.toggle', ['workflow' => $workflow->id, 'state' => $state->id]) }}"}'
                       data-after-success="refresh" {{ $state->is_active ? 'checked' : '' }}>
                <span>فعال</span>
            </label>
            <span data-jsc="footer.edit-form" data-tooltip="ویرایش" class="row-icon btn-circle sm si-edit-3"></span>
            <span data-jsc="footer.info" class="row-icon btn-circle sm si-info"></span>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.state.delete', ['workflow' => $workflow->id, 'state' => $state->id]) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش فرایند</h4>
                @relativeInclude('_state-form')
            </div>
        </div>

        <div class="footer info" style="display: none;">
            <div class="mt-3">
                <h4>مستندات</h4>
                <p class="ltr">{!! $state->docs !!}</p>
            </div>
        </div>
    </div>

</div>
