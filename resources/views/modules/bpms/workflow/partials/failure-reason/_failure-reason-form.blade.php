<form
    action="{{ isset($failureReason) ? safe_route('bpms.failureReason.update', ['workflow' => $workflow->id, 'failureReason' => $failureReason->id]) : safe_route('bpms.failureReason.store', $workflow->id) }}"
    method="post" data-jsc="ajax-form" data-after-success="refresh">
    @csrf

    <div class="row">

        <div class="col-12">
            <div class="input-group">
                <label for="reason">افزودن دلیل شکست</label>
                <input type="text" name="reason" value="{{ $failureReason->reason ?? '' }}">
                <button class="px-5 btn-primary text-primary" type="submit">ذخیره</button>
            </div>
        </div>
    </div>
</form>
