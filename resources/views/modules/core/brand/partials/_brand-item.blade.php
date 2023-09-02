<div class="nestable">
    <div class="list-row sm grid">
        <div class="content nestable-collapse-toggle">
            <div class="scrollable">
                <div class="list-col sm d-flex">
                    <div class="title d-flex flex-column justify-content-start">
                        <span>{{$brand->name_fa}}</span>
                        <span class="clearfix">
                            <small class="subtitle">{{ $brand->name_en }}</small>
                        </span>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.brand.delete', $brand->id) }}","header":"حذف جامعه","message":"آیا قصد دارید این برند را حذف کنید؟","btn":"حذف"}'></a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                @relativeInclude('_brand-form', ['brand' => $brand])
            </div>
        </div>
    </div>
</div>
