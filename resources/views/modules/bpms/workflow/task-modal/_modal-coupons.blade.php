<div class="tab-content">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-procent-circle-r"></i>
            <span class="title">صدور کد تخفیف</span>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row">
                @relativeInclude('_modal-coupon-form')

                <div class="col-12">
                    <div class="line-separator first p-0 mt-0"></div>
                </div>

                @foreach($taskRelatedCoupons as $coupon)
                    @include('modules.salesflow.coupon.partials._coupon-item')
                @endforeach
            </div>
        </div>

    </div>
</div>
