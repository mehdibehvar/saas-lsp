<div class="list-row sm grid ltr">
    <div class="content nestable-collapse-toggle">
        <div class="scrollable">
            <div class="list-col lg m-0">
                <div class="title">
                    <div class="d-flex flex-column align-items-start">
                        <div>
                            <i class="si-copy-r ms-auto cursor-pointer fs-18" data-tooltip="کپی لینک کوتاه"
                               data-jsc="copy" data-value="{{ $shortLink->short_url }}"></i>
                            {{ getUrlWithoutProtocol($shortLink->short_url) }}
                        </div>
                        <div class="subtitle fs-12">
                            <i class="si-copy-r ms-auto cursor-pointer fs-15" data-tooltip="کپی لینک"
                               data-jsc="copy" data-value="{{ $shortLink->url }}"></i>
                            {{ getUrlWithoutProtocol($shortLink->url) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="list-col sm align-items-end">
            @if($shortLink->source)
                <i class="icon fs-22 {{ $shortLink->source->getIconClass() }}"
                   data-tooltip="{{ ucfirst($shortLink->source->value) }}"
                   style="{{ $shortLink->source->getIconStyle() }}"></i>
            @endif
        </div>
        <div class="list-col sm align-items-center">
            <div class="subtitle">Clicks</div>
            <div class="title">{{ $clicks[$shortLink->provider_id] ?? 0 }}</div>
        </div>
        <div class="d-flex align-items-center">
            <span class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit-form"></span>
            <a href="{{ safe_route('core.shortlink.stats', $shortLink->id) }}" target="_blank"
               class="row-icon sm btn-circle si-chart-column"></a>
            <a href="" class="row-icon ha-show btn-circle sm si-trash" data-jsc="modal#action-modal"
               data-modal='{"action":"{{ safe_route('core.shortlink.delete', $shortLink->id) }}","method":"DELETE","header":"حذف جامعه","message":"آیا قصد دارید این برند را حذف کنید؟","btn":"حذف"}'></a>
        </div>
    </div>
    <div class="footer edit-form" style="display: none;">
        <div class="mt-3">
            <form class="content row ltr" enctype="multipart/form-data" method="post"
                  data-after-success="refresh" data-jsc="ajax-form"
                  action="{{ safe_route('marketing.campaign.shortLinksUpdate', $campaign->id) }}">
                @csrf

                @method('PUT')
                <input type="hidden" name="backurl" value="{{ safe_route('marketing.campaign.edit', ['campaign' => $campaign->id, 'tab' => 'shortlinks']) }}">
                <input type="hidden" name="short_link_id" value="{{ $shortLink->id }}">

                <div class="col-12">
                    <div class="input-group">
                        <label data-tooltip="لینک کوتاه ایجاد شده برای استفاده در کجاست؟">UTM Source</label>
                        <div class="card-checked no-after">
                            <i class="icon si-minus-circle-r"></i>
                            <input class="hide" type="radio" {{ !isset($shortLink) || !$shortLink->source ? 'checked' : '' }}
                            name="source" value="">
                        </div>
                        @foreach($sources as $source)
                            <div class="card-checked no-after" data-tooltip="{{ ucfirst($source->value) }}">
                                <i class="icon {{ $source->getIconClass() }}" style="{{ $source->getIconStyle() }}"></i>
                                <input class="hide" type="radio" name="source" value="{{ $source->value }}"
                                        {{ isset($shortLink->source) && $shortLink->source == $source ? 'checked' : '' }}>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-12">
                    <div class="row">
                        <div class="col-11">
                            <input type="text" name="budget" placeholder="بودجه(تومان)" value="{{ $shortLink->budget ?? '' }}">
                        </div>
                        <div class="col-1">
                            <button type="submit" class="btn btn-primary w-100">{{ $btnName }}</button>
                        </div>
                    </div>
                </div>

            </form>
        </div>
    </div>
</div>
