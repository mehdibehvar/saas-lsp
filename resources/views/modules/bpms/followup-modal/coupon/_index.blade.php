<div class="tab-content coupons {{ isset($currentTab) && $currentTab == 'coupons' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-procent-circle-r"></i>
            <span class="title">صدور کد تخفیف برای {{ $task->username }}</span>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row">
                @relativeInclude('_coupon-form', ['coupon' => null])

                @if(count($followupManager->taskCoupons) > 0)
                    @foreach($followupManager->taskCoupons as $coupon)
                        @relativeInclude('_coupon-item')
                    @endforeach
                @else
                    <p>موردی یافت نشد!</p>
                @endif
            </div>
        </div>

    </div>
</div>
