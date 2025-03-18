<div class="tab-content task-data {{ isset($currentTab) && $currentTab == 'task-data' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-info-r"></i>
            <span class="title">اطلاعات تسک</span>
        </div>
        @if(!empty($taskInfo->normalized_description))
            <div class="list-row-simple bg-secondary-7 py-4 m-0">
                <div class="t-text fw-700">توضیحات</div>
                <span class="t-text">{!! $taskInfo->normalized_description !!}</span>
            </div>
        @endif

        <div class="list-row-simple bg-white m-0">
            <div class="row">

                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">شناسه</div>
                        <span class="flex-row p-0 align-items-center gap-2 cursor-pointer" data-jsc="copy"
                            data-value="{{ $task->id }}">
                            <i class="si-copy-r"></i>
                            <span>{{ $task->id }}</span>
                        </span>
                    </div>
                </div>
                @if($task->mobile)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <a class="card gap-0 bg-secondary-3 pe-3 ps-2 pt-2 pb-1 h-100" data-jsc="copy"
                            data-value="{{ $task->mobile }}">
                            <div class="align-items-start t-subtitle fw-400 lh-1-5 p-0">موبایل</div>
                            <span class="flex-row p-0 align-items-center gap-2">
                                <i class="si-copy-r"></i>
                                {{ $task->mobile }}
                            </span>
                        </a>
                    </div>
                @endif
                @if($task->email)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <a class="card gap-0 bg-secondary-3 pe-3 ps-2 pt-2 pb-1 h-100" data-jsc="copy"
                            data-value="{{ $task->email }}">
                            <div class="align-items-start t-subtitle fw-400 lh-1-5 p-0">ایمیل</div>
                            <span class="flex-row p-0 align-items-center gap-2 truncate">
                                <i class="si-copy-r"></i>
                                <span class="truncate">{{ $task->email }}</span>
                            </span>
                        </a>
                    </div>
                @endif
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">کاربر مربوطه</div>
                        <div class="flex-row p-0 align-items-center">
                            <img class="avatar" data-tooltip="{{ $task->username }}"
                                src="{{ $task->user?->avatar_image['url'] ?? \App\Core\Media\Enums\MediaDefaultsEnum::USER->getViteUrl() }}">
                            <span>{{ $task->username }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">پیگیری کننده</div>

                        <div class="flex-row p-0 align-items-center">
                            @if($task->pinned)
                                <img src="{{ Vite::image('icons/pin.svg') }}" alt="Pinned" class="position-relative"
                                    style="width: 12px;margin-bottom: -8px;margin-left: -15px;z-index: 999;">
                            @endif
                            <img class="avatar" data-tooltip="{{ $task->owner->display_name ?? 'فاقد پیگیری کننده' }}"
                                src="{{ $task->owner?->avatar_image['url'] ?? \App\Core\Media\Enums\MediaDefaultsEnum::USER->getViteUrl() }}">
                            <span>{{ $task->owner->display_name ?? 'فاقد پیگیری کننده' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">ایجاد کننده</div>

                        <div class="flex-row p-0 align-items-center">
                            @if(!is_null($task->creator))
                                <img class="avatar" data-tooltip="{{ $task->creator->display_name }}"
                                    src="{{ $task->creator->avatar_image['url'] ?? '' }}">
                                <span>{{ $task->creator->display_name }}</span>
                            @else
                                <img class="avatar" data-tooltip="{{ config('user.system_name') }}"
                                    src="{{ \App\Core\Media\Enums\MediaDefaultsEnum::USER->getViteUrl() }}">
                                {{ config('user.system_name') }}
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">محصول</div>
                        <span class="p-0">{{ $task->entity_title }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">قیف مربوطه</div>
                        <span class="p-0">{{ $task->workflow->name_fa }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 px-3 pt-2 pb-1 h-100 {{ $task->state->position->bgColor() . '-7' }}">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5 bg-transparent">وضعیت</div>
                        <span class="p-0">{{ $task->state->name_fa }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 px-3 pt-2 pb-1 h-100 {{ $task->priority->bgColor() }}">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5 bg-transparent">اولویت</div>
                        <span class="p-0">{{ $task->priority->toPersian() }}</span>
                    </div>
                </div>
                @if($task->current_success_probability)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                            <div class="header p-0 t-subtitle fw-400 lh-1-5">احتمال موفقیت</div>
                            <div class="p-0 d-flex align-items-center gap-1 flex-row">
                                <span class="radio-image sm info"
                                    style="background-image: url({{ $task->current_success_probability->toImage()->getViteUrl() }}) !important;opacity: 1 !important;"></span>
                                <span>{{ $task->current_success_probability->toPersian() }}</span>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">کل پیگیری ها</div>
                        <span class="p-0">{{ $task->followup_count }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">کدهای تخفیف</div>
                        <span class="p-0">{{ count($followupManager->taskCoupons) }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">پیام های ارسال شده</div>
                        <span class="p-0">{{ count($followupManager->taskNotices) }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">خرید ها و اقدامات</div>
                        <span class="p-0">{{ count($followupManager->enrollments) }}</span>
                    </div>
                </div>
                @if($task->last_followup_date)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                            <div class="header p-0 t-subtitle fw-400 lh-1-5">آخرین پیگیری</div>
                            <span class="p-0">{{ nice_date($task->last_followup_date, '%d %B Y H:i') }}</span>
                        </div>
                    </div>
                @endif
                @if($task->next_followup_date)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                            <div class="header p-0 t-subtitle fw-400 lh-1-5">پیگیری بعدی</div>
                            <span class="p-0">{{ nice_date($task->next_followup_date, '%d %B Y H:i') }}</span>
                        </div>
                    </div>
                @endif
                @if($task->must_done_at)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                            <div class="header p-0 t-subtitle fw-400 lh-1-5">پایان مهلت انجام تسک</div>
                            <span class="p-0">{{ nice_date($task->must_done_at, '%d %B Y H:i') }}</span>
                        </div>
                    </div>
                @endif
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">ایجاد</div>
                        <span class="p-0">{{ nice_date($task->must_done_at, '%d %B Y H:i') }}</span>
                    </div>
                </div>
                @if(!$workflow->variables->isEmpty())
                    @foreach($workflow->variables as $variable)
                        <div class="col-md-6 col-12">
                            <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                                <div class="header p-0 t-subtitle fw-400 lh-1-5">{{ $variable->name_fa }}</div>
                                <span class="p-0">{!! $task->getVariableValue($variable) !!}</span>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

    </div>
</div>
