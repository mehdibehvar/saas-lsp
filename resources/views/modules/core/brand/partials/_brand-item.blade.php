<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col lg">
                <span class="title">{{ $brand->name_fa }}</span>
                <span class="subtitle">{{ $brand->name_en }}</span>
            </div>
        </div>
        <a href="{{ route('core.brand.edit', $brand->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <span class="row-icon btn-circle sm si-info"
              data-jsc="footer.collapse-contact-info" data-tooltip="اطلاعات برند"></span>
        <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-method="DELETE"
           data-modal='{"action":"{{ route('core.brand.brand.delete', $brand->id) }}","header":"حذف جامعه","message":"آیا قصد دارید این برند را حذف کنید؟","btn":"حذف"}'></a>
    </div>

    @relativeInclude('_brand-contact-info')
</div>
