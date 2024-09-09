<div class="list-row" data-campaign-id="{{ $campaign->id }}">
    <div class="content">
        <div class="scrollable">
            <div class="list-col md">
                <span class="title">{{ $campaign->title }}</span>
                <span class="subtitle">{{ $campaign->slug }}</span>
            </div>
            <div class="list-col md">
                @if($coupon = $campaign->findPrimaryCoupon())
                    <span class="title fa-number">%{{ $coupon->value }} تخفیف</span>
                @endif
                <span class="subtitle fa-number">{{$campaign->shortLinks?->count() ?? 0}} لینک کوتاه</span>
            </div>
        </div>
        <div class="list-col lg">{{ $campaign->banner_display_state ? 'نمایش بنر' : 'عدم نمایش بنر' }}</div>
        <div class="list-col md justify-content-end align-items-end">
            <span class="subtitle sm">از {{ nice_date($campaign->starts_at) }}</span>
            <span class="subtitle sm">تا {{ nice_date($campaign->ends_at) }}</span>
        </div>
        <input class="switch row-icon ms-2" type="checkbox" data-jsc="ajax-request-onChange"
               data-after-success="refresh"
               data-ajax='{"route":"{{ safe_route('marketing.campaign.toggleActive', ['campaign' => $campaign->id, '_method' => 'put']) }}"}'
               name="is_active" {{ $campaign->is_active ? 'checked' : ''  }}>
        <a href="{{ safe_route('marketing.campaign.edit', $campaign->id) }}"
           class="row-icon btn-circle sm si-edit-3"></a>
        <span data-jsc="footer.details" class="row-icon btn-circle sm si-info" data-tooltip="جزئیات کمپین"></span>
        <a href="" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('marketing.campaign.delete', $campaign->id) }}","method":"delete","backurl":"{{ safe_route('marketing.campaign.list') }}","header":"حذف کمپین","message":"آیا قصد دارید این کمپین را حذف کنید؟","btn":"حذف"}'></a>
    </div>

    <div class="footer details" style="display: none;">
        <div class="mt-3">
            @relativeInclude('_campaign-item-detail')
        </div>
    </div>
</div>
