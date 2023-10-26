<section class="transparent" id="widget__crm-general-statistics">
    <div class="card-info grid row row-fix">
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--primary)">
                <i class="icon si-progress fs-24"></i>
                <div class="text">
                    <span class="title">{{ to_persian(5 , 20) }} تسک <strong class="t-title fs-24">امروز</strong></span>
                    <div class="subtitle">
                        {{ to_persian(rand(3,10)) }} پیگیری انجام شده
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--warning)">
                <i class="icon si-timer-2-r fs-24"></i>
                <div class="text">
                    <span class="title ">{{to_persian(rand(50,100))}} تسک تا فردا</span>
                    <div class="subtitle">
                        {{to_persian(rand(20,50))}} تسک تا {{to_persian(7)}} روز آینده
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--success)">
                <i class="icon si-checkbox-square-r fs-24"></i>
                <div class="text">
                    <span class="title ">{{to_persian(3)}}فروش موفق امروز </span>
                    <div class="subtitle">
                        <span class="">{{to_persian(7.8)}}  میلیون تومان</span>
                    </div>
                </div>
            </div>

            </div>
        <div class="col-xxl-3 col-6">
            <div class="item sm active" style="--color-active: var(--danger)">
                <i class="icon si-target-r fs-24"></i>
                <div class="text">
                    <span class="title"> تارگت امروز من {{to_persian(rand(5,20))}} میلیون تومان</span>
                    <div class="progress sm mt-2" data-tooltip="45%">
                        <div class="progress-bar bg-primary-85" role="progressbar" style="width: 45%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

