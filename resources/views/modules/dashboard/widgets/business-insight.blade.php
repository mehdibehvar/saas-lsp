<section class="transparent">
    <div class="card-info grid row row-fix mb-2 mb-sm-0 align-items-stretch">
        <div class="col-xl-3 col-6">
            <div class="item active"
                 style="--color-active: var(--primary)">
                <i class="icon md si-chart-line"></i>
                <div class="text">
                    <span class="title fa-number">امروز، {{ nice_date(now(), 'l %d %B') }}</span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredToday'] }} کاربر</span>،
                        <span class="fa-number"> {{ $paymentStats['paymentsCountToday'] }} خرید</span>،
                        <span class="fa-number">{{ nice_price($paymentStats['paymentsAmountToday']) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-6">
            <div class="item active"
                 style="--color-active: var(--warning)">
                <i class="icon md si-chart-line"></i>
                <div class="text">
                    <span class="title fa-number">دیروز، {{ nice_date(now()->subDay(), 'l %d %B') }}</span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredYesterday'] }} کاربر</span>،
                        <span class="fa-number"> {{ $paymentStats['paymentsCountYesterday'] }} خرید</span>،
                        <span class="fa-number">{{ nice_price($paymentStats['paymentsAmountYesterday']) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-6">
            <div class="item active"
                 style="--color-active: var(--success)">
                <i class="icon md si-chart-line"></i>
                <div class="text">
                    <span class="title">ماه جاری، {{ nice_date(now(), '%B') }}</span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredCurrentMonth'] }} کاربر</span>،
                        <span class="fa-number"> {{ $paymentStats['paymentsCountCurrentMonth'] }} خرید</span>،
                        <span class="fa-number">{{ nice_price($paymentStats['paymentsAmountCurrentMonth']) }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-6">
            <div class="item active"
                 style="--color-active: var(--danger)">
                <i class="icon md si-chart-line"></i>
                <div class="text">
                    <span class="title fa-number">سال جاری،{{ nice_date(now(), 'Y') }} </span>
                    <div class="subtitle">
                        <span class="fa-number">{{ $userStats['usersCountRegisteredCurrentYear'] }} کاربر</span>،
                        <span class="fa-number">{{ $paymentStats['paymentsCountCurrentYear'] }} خرید</span>،
                        <span class="fa-number">{{ nice_price($paymentStats['paymentsAmountCurrentYear']) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
