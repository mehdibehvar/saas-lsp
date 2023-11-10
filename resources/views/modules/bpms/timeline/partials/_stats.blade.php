<div class="col-lg-7 d-flex align-items-center gap-3">
    <button class="btn-light-primary sm btn-circle dropdown right">
        <i class="si-menu-r"></i>
        <span class="menu xl">
            @for($i=0;$i<=3;$i++)
                <span>
                    <img class="avatar xl" src="{{ asset('img/demo/avatar/'.rand(1,10).'.png') }}"
                         alt="">
                    <span class="d-flex flex-column align-items-start">
                        <span class="title fw-600">{{ FAKER('full_name') }} <span
                                class="text-secondary-60">({{ FAKER('course') }})</span></span>
                        <span class="subtitle pt-2">۳۲۹۹۰۰۰ تومان - ۲۳ فروردین ۱۴۰۲</span>
                    </span>
                </span>
            @endfor
        </span>
    </button>
    <span class="t-title">۳ فروش موفق</span>
    <span class="t-subtitle">۲۷.۳ میلیون تومان</span>
</div>
<div class="col-lg-5 d-flex justify-content-end">
    <span class="t-title">
        <i class="icon si-clipboard-text-r"></i>
        ۱۰ تسک دیگه برای امروز داری ...
    </span>
</div>
