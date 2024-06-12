<div class="tab-content {{ $tab == 'shortlinks' ? 'active' : '' }}">
    <div class="padding-x">
        @isset($campaign)
            <p class="fs-17 mb-4">برای انتشار در کدام کانال‌ها می خواهید لینک اختصاصی کمپین ایجاد شود؟</p>
            <form enctype="multipart/form-data" method="post" data-after-success="refresh"
                  action="{{ safe_route('marketing.campaign.shortLinksStore', $campaign->id) }}"
                  data-jsc="ajax-form" class="row">
                @csrf
                <input type="hidden" name="backurl" value="{{ safe_route('marketing.campaign.edit', ['campaign' => $campaign->id, 'tab' => 'shortlinks']) }}">

                <div class="col-12 ltr">
                    <div class="input-group">
                        <label data-tooltip="لینک کوتاه ایجاد شده برای استفاده در کجاست؟">UTM Source</label>
                        @foreach($sources as $source)
                            <div>
                                <div class="card-checked no-after" data-tooltip="{{ ucfirst($source->value) }}">
                                    <i class="icon {{ $source->getIconClass() }}" style="{{ $source->getIconStyle() }}"></i>
                                    <input class="hide" type="checkbox" name="sources[]" value="{{ $source->value }}"
                                            {{ isset($shortLink->source) && $shortLink->source == $source ? 'checked' : '' }}>
                                </div>
                                <input class="fs-12" type="text" name="budgets[]" placeholder="بودجه(تومان)" title="بودجه(تومان)">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <button type="submit" class="btn-primary px-4">ذخیره</button>
                </div>
            </form>

            <div class="shortlinks mt-5">
                @foreach($campaign->shortLinks as $shortLink)
                    @relativeInclude('_short-links-item', ['shortLink' => $shortLink, 'btnName' => 'ویرایش'])
{{--                    <div class="col-12 ltr mb-3">--}}
{{--                        <div class="input-group" style="height: 60px;">--}}
{{--                            <label data-tooltip="کپی" data-jsc="copy" class="cursor-pointer"--}}
{{--                                   data-value="{{ $shortLink->short_url }}" style="min-width: auto">--}}
{{--                                <i class="si-copy-r"></i>--}}
{{--                            </label>--}}
{{--                            <label style="min-width: auto" data-tooltip="{{ ucfirst($shortLink->source->value) }}">--}}
{{--                                <i class="icon fs-24 {{ $shortLink->source->getIconClass() }}"--}}
{{--                                   style="{{ $shortLink->source->getIconStyle() }}"></i>--}}
{{--                            </label>--}}
{{--                            <div class="card-checked no-after">--}}
{{--                                <div class="d-flex align-items-center w-100">--}}
{{--                                    <div style="line-height: 24px">--}}
{{--                                        <div style="line-height: 24px;font-weight: 600" class="fs-14">{{ $shortLink->short_url }}</div>--}}
{{--                                        <div style="line-height: 24px" class="fs-12 text-secondary-40">{{ $shortLink->url }}</div>--}}
{{--                                    </div>--}}
{{--                                    <div style="line-height: 24px" class="ms-auto text-center">--}}
{{--                                        <div style="line-height: 24px;font-weight: 600" class="fs-14">{{ $shortLink->clicks }}</div>--}}
{{--                                        <div style="line-height: 24px" class="fs-12 text-secondary-40">Clicks</div>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
                @endforeach
            </div>
        @else
            <div class="alert bg-warning">در ابتدا باید اطلاعات کمپین را وارد کنید.</div>
        @endif
    </div>
</div>
