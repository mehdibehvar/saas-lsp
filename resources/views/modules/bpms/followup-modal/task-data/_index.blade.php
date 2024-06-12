<div class="tab-content task-data {{ isset($currentTab) && $currentTab == 'task-data' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-info-r"></i>
            <span class="title">اطلاعات تسک</span>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row">
                @if(!$workflow->variables->isEmpty())
                    <div class="col-12">
                        <div class="row">
                            @foreach($workflow->variables as $variable)
                                <div class="col-xxl-3 col-xl-4 col-6">
                                    <div class="text-secondary-70 fw-700">{{ $variable->name_fa }}</div>
                                    <span>{{ $task->getVariableValue($variable) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="line-separator first empty"></div>
                    </div>
                @endif

                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">شناسه</div>
                    <span class="d-flex align-items-center gap-2 cursor-pointer" data-jsc="copy"
                          data-value="{{ $task->id }}">
                        <i class="si-copy-r"></i>
                        <span>{{ $task->id }}</span>
                    </span>
                </div>
                @if($task->mobile)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="text-secondary-70 fw-700">اطلاعات تماس</div>
                        <span class="d-flex align-items-center gap-2 cursor-pointer" data-jsc="copy"
                              data-value="{{ $task->mobile }}">
                            <i class="si-copy-r"></i>
                            <span>{{ $task->mobile }}</span>
                        </span>
                        @if($task->email)
                            <span class="d-flex align-items-center gap-2 cursor-pointer" data-jsc="copy"
                                  data-value="{{ $task->email }}">
                                <i class="si-copy-r"></i>
                                <span>{{ $task->email }}</span>
                            </span>
                        @endif
                    </div>
                @endif
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">کاربر مربوطه</div>
                    <img class="avatar ms-2" data-tooltip="{{ $task->full_name ?? $task->user->display_name }}"
                         src="{{ $task->user?->avatar_url ?? Vite::asset('resources/assets/img/gravatar.jpeg') }}">
                    <span>{{ $task->full_name ?? $task->user->display_name }}</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">پیگیری کننده</div>
                    <img class="avatar ms-2" data-tooltip="{{ $task->owner->display_name ?? 'فاقد پیگیری کننده' }}"
                         src="{{ $task->owner?->avatar_url ?? Vite::asset('resources/assets/img/gravatar.jpeg') }}">
                    <span>{{ $task->owner->display_name ?? 'فاقد پیگیری کننده' }}</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">ایجاد کننده</div>
                    @if(!is_null($task->creator))
                        <img class="avatar ms-2" data-tooltip="{{ $task->creator->display_name }}"
                             src="{{ $task->creator->avatar_url }}">
                        <span>{{ $task->creator->display_name }}</span>
                    @else
                        <span>
                            <img class="avatar ms-2" data-tooltip="{{ config('user.system_name') }}"
                                 src="{{ Vite::asset(config('workflow.default_avatar_url')) }}">
                            {{ config('user.system_name') }}
                        </span>
                    @endif
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">محصول</div>
                    <span class="fs-13">{{ $task->entity_title }}</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">قیف مربوطه</div>
                    <span>{{ $task->workflow->name_fa }}</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">وضعیت</div>
                    <span class="{{ $task->state->position->textColor() }}">{{ $task->state->name_fa }}</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="text-secondary-70 fw-700">اولویت</div>
                    <span class="{{ $task->priority->textColor() }}">{{ $task->priority->toPersian() }}</span>
                </div>
                @if($task->current_success_probability)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="text-secondary-70 fw-700">احتمال موفقیت</div>
                        <div class="d-flex align-items-center gap-2">
                        <span class="radio-image info"
                              style="background-image: url({{ $task->current_success_probability->toImage() }}) !important;opacity: 1 !important;"></span>
                            <span>{{ $task->current_success_probability->toPersian() }}</span>
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <div class="row">
                        <div class="col-xxl-3 col-xl-4 col-6">
                            <div class="text-secondary-70 fw-700">کل پیگیری ها</div>
                            <span>{{ $task->followup_count }}</span>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-6">
                            <div class="text-secondary-70 fw-700">کدهای تخفیف</div>
                            <span>{{ count($followupManager->taskCoupons) }}</span>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-6">
                            <div class="text-secondary-70 fw-700">پیام های ارسال شده</div>
                            <span>{{ count($followupManager->taskNotices) }}</span>
                        </div>
                        <div class="col-xxl-3 col-xl-4 col-6">
                            <div class="text-secondary-70 fw-700">خرید ها و اقدامات</div>
                            <span>{{ count($followupManager->enrollments) }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="row">
                        @if($task->last_followup_date)
                            <div class="col-xxl-3 col-xl-4 col-6">
                                <div class="text-secondary-70 fw-700">تاریخ آخرین پیگیری</div>
                                <span>{{ nice_date($task->last_followup_date, '%d %B Y H:i') }}</span>
                            </div>
                        @endif
                        @if($task->next_followup_date)
                            <div class="col-xxl-3 col-xl-4 col-6">
                                <div class="text-secondary-70 fw-700">تاریخ پیگیری بعدی</div>
                                <span>{{ nice_date($task->next_followup_date, '%d %B Y H:i') }}</span>
                            </div>
                        @endif
                        @if($task->must_done_at)
                            <div class="col-xxl-3 col-xl-4 col-6">
                                <div class="text-secondary-70 fw-700">تاریخ پایان مهلت انجام تسک</div>
                                <span>{{ nice_date($task->must_done_at, '%d %B Y H:i') }}</span>
                            </div>
                        @endif
                        <div class="col-xxl-3 col-xl-4 col-6">
                            <div class="text-secondary-70 fw-700">تاریخ ایجاد</div>
                            <span>{{ nice_date($task->must_done_at, '%d %B Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                @if(!empty($taskInfo->normalized_description))
                    <div class="col-12">
                        <div class="list-row-simple mx-0 mt-4">
                            <div class="text-secondary-70 fw-700">توضیحات</div>
                            <span>{!! $taskInfo->normalized_description !!}</span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
