<section class="transparent">
    <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
        <div class="col-xl-4 col-6">
            <div class="item lg active"
                 style="--color-active: var(--primary)">
                <i class="icon si-chart-line"></i>
                <div class="text">
                    <span class="title fa-number">امروز، {{ verta()->format('l %d %B') }}</span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredToday'] }} کاربر</span>،
                        <span class="fa-number"> {{ $paymentStats['paymentsCountToday'] }} خرید</span>،
                        <span
                            class="fa-number"> {{ round($paymentStats['paymentsAmountToday'] / 1000000, 1) }} میلیون تومان</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-6">
            <div class="item lg active"
                 style="--color-active: var(--warning)">
                <i class="icon si-chart-line"></i>
                <div class="text">
                    <span class="title">ماه جاری، {{ verta()->format('%B') }}</span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredCurrentMonth'] }} کاربر</span>،
                        <span class="fa-number"> {{ $paymentStats['paymentsCountCurrentMonth'] }} خرید</span>،
                        <span class="fa-number"> {{ round($paymentStats['paymentsAmountCurrentMonth'] / 1000000, 1) }} میلیون تومان</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-6">
            <div class="item lg active"
                 style="--color-active: var(--success)">
                <i class="icon si-chart-line"></i>
                <div class="text">
                    <span class="title fa-number">سال جاری،{{ verta()->format('Y') }} </span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredCurrentYear'] }} کاربر</span>
                        <span class="fa-number">{{ $paymentStats['paymentsCountCurrentYear'] }} خرید</span>
                        <span class="fa-number">{{ round($paymentStats['paymentsAmountCurrentYear'] / 1000000, 1) }} میلیون تومان</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
