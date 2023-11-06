<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="list-col">
                <span class="title">{{ $workflow->name_fa }}</span>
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

        <div class="list-col sm fs-13">{{ $workflow->type->toPersian() }}</div>

        <div class="d-flex align-items-center">
            @if(!$workflow->is_default)
                <span class="row-icon btn-circle sm si-check-circle"
                      data-jsc="modal#action-modal" data-tooltip="تنظیم به عنوان ورکفلو پیشفرض"
                      data-modal='{"action":"{{ route('bpms.workflow.toggleDefault', $workflow->id) }}","header":"انتخاب به عنوان پیشفرض","message":"آیا قصد دارید این ورکفلو را به عنوان ورکفلو پیشفرض در تایپ {{ $workflow->type->toPersian() }} انتخاب کنید؟","btn":"ذخیره"}'></span>
            @else
                <i class="row-icon btn-circle sm si-check-circle text-success"></i>
            @endif
            <a href="{{ route('bpms.workflow.screen', $workflow->id) }}" target="_blank"
               class="row-icon btn-circle sm si-eye"></a>
            <a href="{{ route('bpms.workflow.edit', $workflow->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
            <span data-tooltip="حذف" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
                  data-modal='{"action":"{{ route('bpms.workflow.delete', $workflow->id) }}","header":"حذف فرایند","message":"آیا قصد دارید این فرایند را حذف کنید؟","btn":"حذف"}'></span>
        </div>

    </div>
</div>
