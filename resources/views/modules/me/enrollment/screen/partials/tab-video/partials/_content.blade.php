<div class="row align-items-center padding">
    <div class="col-lg-3">
        <a href="#" class="btn-outline-primary">
            تکمیل جلسه
            <i class="si-check-r"></i>
        </a>
    </div>
    <div class="col-lg-9 d-flex justify-content-end">
        <div class="btn-light-secondary ms-2">
            <i class="si-chevron-right-r"></i>
            جلسه قبل
        </div>
        <div class="btn-light-secondary">
            جلسه بعد
            <i class="si-chevron-left-r"></i>
        </div>
    </div>
    <div class="col-12 mt-5">
        <h3 class="t-title lg">
            {{ FAKER('lesson') }}
        </h3>
    </div>
    <div class="col-12">
        <p class="t-text text-secondary-70">{!! FAKER('comment') !!}</p>
    </div>
</div>
