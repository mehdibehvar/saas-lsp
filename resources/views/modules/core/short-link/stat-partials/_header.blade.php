<div class="padding-x">
    <div class="shadow header">
        <div class="list-row shadow px-3" style="border-radius: 4px">
            <div class="content px-0">
                <i class="separator si-send-2-r"></i>
                <div class="list-col">
                    <span class="title lg fa-number">{{ $linkDetails['clicks'] }} کلیک</span>
                </div>
                <div class="list-col flex-grow-1 align-items-start ltr">
                    <span class="subtitle">
                        <i class="si-copy-r ms-auto cursor-pointer fs-18" data-tooltip="کپی لینک کوتاه"
                           data-jsc="copy" data-value="{{ $shortLink->short_url }}"></i>
                        {{ getUrlWithoutProtocol($shortLink->short_url) }}
                    </span>
                    <small class="title">
                        <i class="si-copy-r ms-auto cursor-pointer fs-15" data-tooltip="کپی لینک"
                           data-jsc="copy" data-value="{{ $shortLink->url }}"></i>
                        {{ getUrlWithoutProtocol($shortLink->url) }}
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
