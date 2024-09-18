<div class="list-row sm grid ltr">
    <div class="content nestable-collapse-toggle">
        <div class="scrollable">
            <div class="list-col lg m-0">
                <div class="title">
                    <div class="d-flex flex-column align-items-start">
                        <div class="d-flex align-items-center">
                            <i class="si-copy-r ms-auto cursor-pointer fs-18" data-tooltip="کپی لینک کوتاه"
                               data-jsc="copy" data-value="{{ $shortLink->short_url }}"></i>
                           <span> {{ getUrlWithoutProtocol($shortLink->short_url) }}</span>
                            <span class="subtitle ps-1">{{ $shortLink->title ? "({$shortLink->title})" : '' }}</span>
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
            @relativeInclude('_link-form', ['shortLink' => $shortLink, 'btnName' => 'ویرایش'])
        </div>
    </div>
</div>
