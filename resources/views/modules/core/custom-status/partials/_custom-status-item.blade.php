<div class="nestable">
    <div class="list-row sm grid">
        <div class="content">
            <div class="scrollable">
                <div class="list-col md d-flex">
                    <div class="title fw-700 position-relative">
                        @if($customStatus->color !==null)
                            <span class="position-absolute" style="width:5px;height:100%;background-color:{{$customStatus->color}}"></span>
                        @endif
                        <span class="mx-3">
                            <div class="md">{{ $customStatus->name_fa }}</div>
                            <small class="subtitle">{{ $customStatus->name_en }}</small>
                        </span>
                    </div>
                </div>
                <i class="separator"></i>
                <div
                    class="list-col md fs-14 fw-700 text-secondary">
                    <span class="text-secondary-20">انتخاب محصول: </span>
                    {{ $customStatus->entity_type->toPersian() }}
                </div>
                <i class="separator"></i>
                @if(request('et') === 'shop_orders')
                    <div
                        class="list-col md fs-14 fw-700 text-secondary">
                        <span class="text-secondary-20">تعداد سفارشات: </span>
                        <a class="text-primary"
                           href="{{safe_route('shop.order.list',['csi'=> $customStatus->id])}}">{{ $customStatus->orders()->count() }}
                            آیتم </a>
                    </div>
                @endif
            </div>
            <div class="d-flex align-items-center">
                <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form" data-tooltip="ویرایش"></span>
                <a href="" class="row-icon ha-show btn-circle sm si-trash" data-tooltip="حدف"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('core.custom-status.delete', $customStatus->id) }}","header":"حذف وضعیت","message":"آیا قصد دارید این وضعیت را حذف کنید؟","btn":"حذف"}'>
                </a>
            </div>
        </div>
        <div class="footer edit-form" style="display: none;">
            <div class="mt-3">
                <h4 class="mb-3">ویرایش وضعیت</h4>
                @relativeInclude('_custom-status-form', compact('customStatus'))
            </div>
        </div>
    </div>
</div>
