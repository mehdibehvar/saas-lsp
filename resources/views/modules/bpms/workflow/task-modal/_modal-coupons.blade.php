<div class="tab-content coupons {{ isset($currentTab) && $currentTab == 'coupons' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-procent-circle-r"></i>
            <span class="title">صدور کد تخفیف</span>
            <button onclick="toggleClass(this, '.coupon-form', 'd-none')"
                    class="btn-primary sm me-auto">کدتخفیف جدید
            </button>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row">
                @relativeInclude('_modal-coupon-form')

                @if($taskRelatedCoupons->count() > 0)
                    @foreach($taskRelatedCoupons as $coupon)
                        @include('modules.salesflow.coupon.partials._coupon-item', ['afterSuccess' => 'closure', 'actionData' => 'data-fn=reloadCurrentTask data-tab=coupons', 'source' => "task:$task->id"])
                    @endforeach
                @else
                    <p>موردی یافت نشد!</p>
                @endif
            </div>
        </div>

    </div>
</div>
