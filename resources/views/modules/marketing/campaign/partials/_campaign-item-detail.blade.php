<p class="fa-number is-loading" style="display: none">
    {{ $campaign->description }}
</p>

<div class="loader" style="display: none">
    <v-loading
        :is-loading="true"
    ></v-loading>
</div>
<div class="shortlinks-container mt-4">

</div>

<div class="col-12 ltr mb-3 shortlink-item" style="display: none">
    <div class="input-group" style="height: 60px;">
        <label data-tooltip="کپی" data-jsc="copy" class="cursor-pointer shortlink-short-url-label"
               data-value="" style="min-width: auto">
            <i class="si-copy-r"></i>
        </label>
        <label class="shortlink-source-icon-label" style="min-width: auto" data-tooltip="">
            <i class="icon fs-24 shortlink-source-icon"
               style=""></i>
        </label>
        <div class="card-checked no-after">
            <div class="d-flex align-items-center w-100 gap-3 justify-content-between">
                <div class="lh-24 col-2">
                    <div style="font-weight: 600" class="fs-14 lh-24 shortlink-short-url"></div>
                </div>
                <div class="lh-24 text-center shortlink-clicks-container">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-clicks"></div>
                    <div class="lh-24 fs-12 text-secondary-40">کلیک</div>
                </div>
                <div class="lh-24 text-center">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-user"></div>
                    <div class="lh-24 fs-12 text-secondary-40">کاربر</div>
                </div>
                <div class="lh-24 text-center">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-sales-flow-carts"></div>
                    <div class="lh-24 fs-12 text-secondary-40">سبد خرید</div>
                </div>
                <div class="lh-24 text-center">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-lms-enrollments"></div>
                    <div class="lh-24 fs-12 text-secondary-40">ثبت نامی</div>
                </div>
                <div class="lh-24 text-center">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-sales-flow-payments"></div>
                    <div class="lh-24 fs-12 text-secondary-40">پرداخت</div>
                </div>
                <div class="lh-24 text-center">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-core-comments"></div>
                    <div class="lh-24 fs-12 text-secondary-40">کامنت</div>
                </div>
                <div class="lh-24 text-center">
                    <div style="font-weight: 600" class="lh-24 fs-14 fa-number shortlink-bpms-tasks"></div>
                    <div class="lh-24 fs-12 text-secondary-40">تسک</div>
                </div>
            </div>
        </div>
    </div>
</div>
