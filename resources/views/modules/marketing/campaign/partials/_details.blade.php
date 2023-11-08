<p class="fa-number">
    {{ sprintf('کمپین یلدا با تخفیف %s٪ از %s تا %s فعال است.', $campaign->findPrimaryCoupon()?->value, nice_date($campaign->starts_at), nice_date($campaign->ends_at)) }}
</p>
<div class="shortlinks mt-4">
    @foreach($campaign->shortLinks as $shortLink)
        <div class="col-12 ltr mb-3">
            <div class="input-group" style="height: 60px;">
                <label data-tooltip="کپی" data-jsc="copy" class="cursor-pointer"
                       data-value="{{ $shortLink->short_url }}" style="min-width: auto">
                    <i class="si-copy-r"></i>
                </label>
                <div class="card-checked no-after">
                    <div class="d-flex align-items-center w-100 gap-3 justify-content-between">
                        <div style="line-height: 24px">
                            <div style="line-height: 24px;font-weight: 600"
                                 class="fs-14">{{ $shortLink->short_url }}</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">{{ $shortLink->clicks }}</div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">کلیک</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">
                                {{ $campaign->utmLogs->where('source', '=', $shortLink->source->value)
                                        ->where('entity_type', '=', 'users')->count() }}
                            </div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">User</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">
                                {{ $campaign->utmLogs->where('source', '=', $shortLink->source->value)
                                        ->where('entity_type', '=', 'salesflow_carts')->count() }}
                            </div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">سبد خرید</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">
                                {{ $campaign->utmLogs->where('source', '=', $shortLink->source->value)
                                        ->where('entity_type', '=', 'lms_enrollments')->count() }}
                            </div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">ثبت نامی</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">
                                {{ $campaign->utmLogs->where('source', '=', $shortLink->source->value)
                                        ->where('entity_type', '=', 'salesflow_payments')->count() }}
                            </div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">پرداخت</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">
                                {{ $campaign->utmLogs->where('source', '=', $shortLink->source->value)
                                        ->where('entity_type', '=', 'core_comments')->count() }}
                            </div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">کامنت</div>
                        </div>
                        <div style="line-height: 24px" class="text-center">
                            <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">
                                {{ $campaign->utmLogs->where('source', '=', $shortLink->source->value)
                                        ->where('entity_type', '=', 'bpms_tasks')->count() }}
                            </div>
                            <div style="line-height: 24px" class="fs-12 text-secondary-40">تسک</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
