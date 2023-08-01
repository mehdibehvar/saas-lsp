<form class="list-row-simple bg-secondary-7 m-0 user-file-form d-none"
      method="POST" action="{{ route('bpms.workflow.followup.store', $task->id) }}"
      data-jsc="ajax-form" data-after-success="replace" data-target="">
    @csrf

    <div class="row">
        <div class="col-sm-6 col-12">
            <div class="input-group">
                <label for="">کانال پیگیری</label>
                <select class="sm" name="channel">
                    @foreach(\App\Core\BPMS\Enums\FollowupChannel::cases() as $case)
                        <option value="{{ $case->value }}">{{ $case->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-sm-6 col-12">
            <div class="input-group">
                <label for="">وضعیت</label>
                <select name="state">
                    @foreach($workflow->states as $state)
                        <option {{ $task->state_id == $state->id ? 'selected' : '' }} value="{{ $state->id }}">{{ $state->name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-12">
            <textarea name="result" placeholder="نتیجه پیگیری ..."></textarea>
        </div>

        <div class="col-xl-3 col-sm-6 d-flex justify-content-center justify-content-sm-start">
            <label class="fw-500">چقدر احتمال میدی پیگیری موفق باشه؟</label>
        </div>
        <div class="col-xxl-6 col-xl-4 col-sm-6">
            <div
                class="d-flex justify-content-center justify-content-sm-end justify-content-xl-start gap-2 mb-4 mb-sm-0">
                @foreach(\App\Core\BPMS\Enums\SuccessProbability::cases() as $case)
                    <input type="radio" name="success_probability" class="radio-image"
                           value="{{ $case->value }}" data-tooltip="{{ $case->toPersian() }}"
                           style="background-image: url({{ $case->toImage() }}) !important;">
                @endforeach
            </div>
        </div>
        <div class="col-xxl-2 col-xl-3 col-sm-8">
            <input type="text" class="sm datepicker-end ltr" name="next_followup_date" placeholder="تاریخ پیگیری بعدی"/>
        </div>
        <div class="col-xxl-1 col-xl-2 col-sm-4">
            <button class="btn-success sm w-100">ثبت</button>
        </div>
    </div>
</form>
