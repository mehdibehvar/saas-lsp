<div class="list-row grid">
    <div class="content">
        @if($receivedSms->message == '11')
            <div class="btn btn-danger disable-hover sm fs-16" style="cursor: text">11</div>
            <span class="text-danger me-2">(درخواست لغو اشتراک)</span>
        @elseif($receivedSms->message == '12')
            <div class="btn btn-success disable-hover sm fs-16" style="cursor: text">12</div>
            <span class="text-success me-2">(درخواست فعالسازی اشتراک)</span>
        @else
            <div class="list-col">
                {{ $receivedSms->message }}
            </div>
        @endif
        <div class="list-col me-auto text-start ltr">
            {{ $receivedSms->received_at->main }}
        </div>
    </div>
</div>

<style>
    .disable-hover {
        pointer-events: none;
    }
</style>
