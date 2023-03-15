<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <div class="title">{{ $gateway->name_fa }}</div>
                <div class="subtitle">{{ $gateway->name_en }}</div>
            </div>
        </div>
        <div class="list-col md {{ $gateway->is_active ? 'text-success' : 'text-danger' }}">{{ $gateway->is_active ? 'فعال' : 'غیرفعال' }}</div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('salesflow.gateway.delete', $gateway->id) }}","header":"حذف درگاه","message":"آیا قصد دارید این درگاه را حذف کنید؟","btn":"حذف"}'></span>
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <h4 class="mb-3">ویرایش کدتخفیف</h4>
            @relativeInclude('form', ['gateway' => $gateway])
        </div>
    </div>
</div>
