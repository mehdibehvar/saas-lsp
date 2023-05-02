<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable" onclick="$(this).toggleClass('active').closest('.nestable').children('.nestable').toggleClass('active');$(this).closest('.nestable').toggleClass('active-nestable')">
                <div class="list-col lg d-flex">
                    <div class="title d-flex flex-column justify-content-start">
                        <span>{{$address->user->display_name}}</span>
                        <span class="clearfix">
                            <small class="subtitle">{{ $address->address }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col md fs-14 {{ $address->is_verified ? 'text-success' : 'text-danger' }}">{{ $address->is_verified ? 'تایید شده' : 'تایید نشده' }}</div>
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ route('core.location.address.delete', $address->id) }}","header":"حذف جامعه","message":"آیا قصد دارید این آدرس را حذف کنید؟","btn":"حذف"}'></a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش جامعه</h4>
                @relativeInclude('_address-form', ['address' => $address])
            </div>
        </div>
    </div>
</div>
