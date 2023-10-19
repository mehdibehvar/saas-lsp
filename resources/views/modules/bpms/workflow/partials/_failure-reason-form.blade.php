<form
    action="{{ isset($failureReason) ? route('bpms.failureReason.update', ['workflow' => $workflow->id, 'failureReason' => $failureReason->id]) : route('bpms.failureReason.store', $workflow->id) }}"
    method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="row">

        <div class="col-12">
            <p class="mb-2">افزودن دلیل شکست</p>
            <div class="textarea">
                <textarea name="reason" rows="2">{!! $failureReason->reason ?? '' !!}</textarea>
            </div>
        </div>

        <div class="col-12 ">
            <button class="px-5 btn-success me-auto" type="submit">ذخیره</button>
        </div>
    </div>
</form>
