<div class="row align-items-center padding">
    <div class="col-lg-3">
        <a href="#" class="btn-outline-primary">
            تکمیل جلسه
            <i class="si-check-r"></i>
        </a>
    </div>
    <div class="col-lg-9 d-flex justify-content-end">
        @if(!is_null($chapter->prev()))
            <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapter->prev()?->id]) }}" class="btn-light-secondary ms-2">
                <i class="si-chevron-right-r"></i>
                جلسه قبل
            </a>
            @endif
            @if(!is_null($chapter->next()))
                <a href="{{ route('me.enrollment.screen',[$product->id,$chapter->id,$chapter->next()?->id]) }}" class="btn-light-secondary ms-2">
                    جلسه بعد
                    <i class="si-chevron-left-r"></i>
                </a>
            @endif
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
