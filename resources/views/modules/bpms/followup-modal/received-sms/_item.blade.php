<div class="list-row grid">
    <div class="content">
            @if($receivedSms->message == '11')
                <div class="btn btn-outline-danger sm fs-16" style="cursor: text">11</div>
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
