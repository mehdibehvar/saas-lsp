<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }} <small class="badge-secondary-light sm rounded">{{ $workflow->type->toPersian() }}</small></span>
                <small class="subtitle">{{ $workflow->name_en }}</small>
            </div>
            <div class="list-col full flex-row">
                <div class="workflow-states without-icon">
                    @foreach ($workflow->states as $state)
                        @if(!$state->position->isFinal())
                            <span class="pb-md" style="--theme: {{ $state->payload['color'] ?? '#eaeaea' }}">
                                {{ $state->name_fa }}
                                <small class="footer">
                                    {{ to_persian($state->tasks_count) }}
                                </small>
                            </span>
                        @endif
                    @endforeach
                    <div class="dropdown right" style="--theme: var(--primary-20)">
                        <i class="first si-flag-2 end-0 md"></i>
                        مراحل پایانی
                        <i class="si-chevron-down-r ms-2"></i>
                        <div class="menu">
                            @foreach ($workflow->states as $state)
                                @if($state->position->isFinal())
                                    <span style="--theme: {{ $state->payload['color'] ?? '#eaeaea' }}">
                            {{ $state->name_fa }}
                            <small class="sm rounded badge text-secondary me-auto" style="background: {{ $state->payload['color'] ?? '#eaeaea' }}">
                                {{ to_persian($state->tasks_count) }}
                            </small>
                        </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row-icon btn-circle sm dropdown left ha-show d-lg-none me-0">
            <i class="si-info"></i>
            <div class="menu">
                <label
                    data-jsc="modal#action-modal"
                    data-modal='{"action":"{{ safe_route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'
                >
                    <input
                        type="checkbox"
                        {{ $workflow->is_default ? 'checked' : '' }}
                        class="switch {{ $workflow->is_default ? 'success' : '' }}"
                    >
                    ورکفلو پیشفرض
                </label>
                <div class="separator"></div>
                <a href="{{ safe_route('bpms.workflow.edit', $workflow->id) }}" target="_blank">
                    <i class="icon si-edit-3"></i>
                    ویرایش
                </a>
                <a href="#"
                   data-jsc="modal#action-modal"
                   data-modal='{"action":"{{ safe_route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'
                >
                    <i class="icon si-trash"></i>
                    حذف
                </a>
            </div>
        </div>
        <div class="d-flex align-items-center d-none d-lg-flex">
            <input
                type="checkbox"
                {{ $workflow->is_default ? 'checked' : '' }}
                class="switch {{ $workflow->is_default ? 'success' : '' }} ms-4"
                data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                data-jsc="modal#action-modal"
                data-modal='{"action":"{{ safe_route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'
            >

            <a data-tooltip="دریافت کد امبد" data-slug="{{ $workflow->name_en }}"
               class="btn-export-embed row-icon btn-circle sm si-code-r">
            </a>

            <a href="{{ safe_route('bpms.manualBulkAction.index', $workflow->id) }}" data-tooltip="حذف، انتقال و خروجی گرفتن از تسک‌ها"
               class="row-icon btn-circle sm si-wrench">
            </a>

{{--            <a href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}" target="_blank"--}}
{{--               class="row-icon btn-circle sm si-chart-column"></a>--}}
            <a href="{{ safe_route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ safe_route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
