<p class="fa-number">
    {{ sprintf('کمپین یلدا با تخفیف %s٪ از %s تا %s فعال است.', $campaign->findPrimaryCoupon()?->value, nice_date($campaign->starts_at), nice_date($campaign->ends_at)) }}
</p>
<div class="shortlinks mt-4">
    @foreach($data as $shortLinkInfo)
        <div class="col-12 ltr mb-3">
            <div class="input-group" style="height: 60px;">
                <label data-tooltip="کپی" data-jsc="copy" class="cursor-pointer"
                       data-value="{{ $shortLinkInfo['short_url'] }}" style="min-width: auto">
                    <i class="si-copy-r"></i>
                </label>
                <div class="card-checked no-after">
                    <div class="d-flex align-items-center w-100 gap-3 justify-content-between">
                        <div style="line-height: 24px">
                            <div style="line-height: 24px;font-weight: 600"
                                 class="fs-14">{{ $shortLinkInfo['short_url'] }}</div>
                        </div>
                        @foreach($shortLinkInfo['details'] as $label => $detail)
                            <div style="line-height: 24px" class="text-center">
                                <div style="line-height: 24px;font-weight: 600" class="fs-14 fa-number">{{ $detail }}</div>
                                <div style="line-height: 24px" class="fs-12 text-secondary-40">{{ $label }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>
