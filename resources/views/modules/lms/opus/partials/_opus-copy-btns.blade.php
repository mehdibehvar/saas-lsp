<button class="btn sm copy-toast justify-content-between" data-jsc="copy" data-value="{{ $opus->mediaFile?->full_url }}">
    <span class="truncate ltr">{{ $opus->mediaFile?->full_url }}</span>
    فایل رسانه
    <i class="icon si-copy-r"></i>
</button>
<button class="btn sm copy-toast justify-content-between" data-jsc="copy"
        data-value="{{ $opus->sourceFile?->full_url }}">
    <span class="truncate ltr">{{ $opus->sourceFile?->full_url }}</span>
    فایل سورس
    <i class="icon si-copy-r"></i>
</button>
