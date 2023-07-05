<form class="col-lg-9 ajax-form" method="post" data-jsc="ajax-form" data-after-success="refresh" action="{{ route('bpms.workflow.state.save', $workflow->id) }}">
    @csrf
{{--    @if($errors->any()) @dd($errors->all()) @endif--}}
    <div class="row align-items-center padding bg-secondary-3">
        <div class="col-md-4">
            <div class="input">
                <input type="text" name="name_fa">
                <label>نام فارسی</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input ltr">
                <input type="text" name="name_en">
                <label>slug</label>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <label class="w-max-content">آیکون</label>
                <select name="icon" id=""
                        class="select-js-process-steps-icon">
                    <option value="test">test</option>
                </select>
            </div>
        </div>
        <div class="col-12">
            <label class="fw-700 ms-4 position-relative lh-1" style="top: -15px">انتخاب رنگ</label>
            <input type="radio" name="color" class="color-check" value="rgb(255, 255, 255)" style="--bg: rgb(255, 255, 255)">
            <input type="radio" name="color" class="color-check" value="rgb(233, 233, 233)" style="--bg: rgb(233, 233, 233)">
            <input type="radio" name="color" class="color-check" value="rgb(238,205,235)" style="--bg: rgb(238,205,235)">
            <input type="radio" name="color" class="color-check" value="rgb(224,205,238)" style="--bg: rgb(224,205,238)">
            <input type="radio" name="color" class="color-check" value="rgb(209,205,238)" style="--bg: rgb(209,205,238)">
            <input type="radio" name="color" class="color-check" value="rgb(205,224,238)" style="--bg: rgb(205,224,238)">
            <input type="radio" name="color" class="color-check" value="rgb(205,224,238)" style="--bg: rgb(205,224,238)">
            <input type="radio" name="color" class="color-check" value="rgb(226,238,205)" style="--bg: rgb(226,238,205)">
            <input type="radio" name="color" class="color-check" value="rgb(205,238,222)" style="--bg: rgb(205,238,222)">
            <input type="radio" name="color" class="color-check" value="rgb(205,238,232)" style="--bg: rgb(205,238,232)">
            <input type="radio" name="color" class="color-check" value="rgb(241,241,202)" style="--bg: rgb(241,241,202)">
            <input type="radio" name="color" class="color-check" value="rgb(238,227,205)" style="--bg: rgb(238,227,205)">
            <input type="radio" name="color" class="color-check" value="rgb(238,207,205)" style="--bg: rgb(238,207,205)">
            <input type="radio" name="color" class="color-check" value="rgb(241, 188, 188)" style="--bg: rgb(241, 188, 188)">
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <label>حداکثر زمان انجام (ساعت)</label>
                <input type="text" name="timout" class="ltr" placeholder="به ساعت،‌ برای مثال: 2">
            </div>
        </div>
        <div class="col-md-4">
            <div class="input-group">
                <label>موقعیت</label>
                <select name="position_status" id="" class="select-js-process-steps-position">
                    @foreach($workflowStatePositionStatuses as $positionStatus)
                        <option value="{{ $positionStatus->value }}">{{ $positionStatus->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="input ltr">
                <input type="text" name="css_classes">
                <label>css classes</label>
            </div>
        </div>
        <div class="col-md-6">

            <div class="input-group">
                <label>افراد مجاز</label>
                <select name="allowed_roles" id="" class="select-js-process-steps-authorized-persons">
                    @foreach($roles as $role)
                        <option value="{{ $role->name_en }}">{{ $role->name_fa }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <label>
                <input type="checkbox" name="is_active" class="switch">
                فرایند فعال / غیرفعال باشد
            </label>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn-primary sm w-100">
                <i class="si-diskette"></i>
                ذخیره
            </button>
        </div>
        <div class="col-12">
            <div class="line-separator">
                اقدامک‌ها
                <span class="badge-secondary-light sm me-auto">{{ $workflow->states_actions_count_in_persian }} مورد</span>
            </div>
        </div>
        <div class="list-row-simple collapse collapsed m-0">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-group">
                        <label>ایونت</label>
                        <select name="event" id="" class="select-js-process-steps-event">
                            @foreach($workflowStateEventsType as $event)
                                <option value="{{ $event->value }}">{{ $event->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>اقدامک</label>
                        <select name="action" id="" class="select-js-process-steps-step">
                            @foreach($workflowStateActionsType as $action)
                                <option value="{{ $action->value }}">{{ $action->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>تمپلیت</label>
                        <select name="template" id="" class="select-js-process-steps-template">
{{--                            @foreach($notificationMessages as $template)--}}
{{--                                <option value="{{ $template->id }}">{{ $template->event_fa }}</option>--}}
{{--                            @endforeach--}}
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="input-group">
                        <label>ارسال به</label>
                        <select name="send-to" id="" class="select-js-full">
                            @foreach($workflowStateEventSendTo as $sendTo)
                                <option value="{{ $sendTo->value }}">{{ $sendTo->toPersian() }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 mt-4 mt-md-5">
            <div class="list-row head">
                <div class="content align-items-center">
                    <div class="list-col sm">
                        <span class="title">ایونت</span>
                    </div>
                    <div class="list-col sm">
                        <span class="title">اقدامک</span>
                    </div>
                    <div class="list-col flex-grow-1">
                        <span class="title">تمپلیت</span>
                    </div>
                    <div class="list-col xs">
                        <span class="title">ارسال به</span>
                    </div>
                </div>
            </div>
            <?php for ($i = 1;
                       $i <= 2;
                       $i++): ?>
            <div class="list-row type-text hover-action">
                <div class="content">
                    <div class="list-col sm">
                        <span class="title sm fw-600">پس از ایجاد</span>
                        <div class="options ha-show">
                            <a href="#">ویرایش</a>
                            <a class="text-danger-dark" href="#">زباله‌دان</a>
                        </div>
                    </div>
                    <div class="list-col sm">
                        <span class="subtitle">ارسال پیامک</span>
                    </div>
                    <div class="list-col flex-grow-1">
                        <span class="subtitle">همکار گرامی %full_name% عزیز، فرایند با موفقیت انجام شد</span>
                    </div>
                    <div class="list-col xs">
                                                        <span class="subtitle">
                                                            سازنده
                                                        </span>
                    </div>
                </div>
            </div>
            <?php endfor; ?>
        </div>
    </div>
</form>
