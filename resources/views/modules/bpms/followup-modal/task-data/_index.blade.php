<div class="tab-content task-data {{ isset($currentTab) && $currentTab == 'task-data' ? 'active' : '' }}">
    <div class="card h-100 gap-0 pb-0">
        <div class="header py-3">
            <i class="icon si-info-r"></i>
            <span class="title">اطلاعات تسک</span>
        </div>

        <div class="list-row-simple bg-white m-0">
            <div class="row">
                @if(!empty($taskInfo->normalized_description))
                    <div class="col-12">
                        <div class="card gap-0 bg-primary-7 mb-3 pb-3">
                            <div class="header bg-transparent pb-0">توضیحات</div>
                            <span>{!! $taskInfo->normalized_description !!}</span>
                        </div>
                    </div>
                @endif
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
                        <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                            <div class="header p-0 t-subtitle fw-400 lh-1-5">اطلاعات تماس</div>
                            <span class="flex-row p-0 align-items-center gap-2 cursor-pointer" data-jsc="copy"
                                  data-value="{{ $task->mobile }}">
                            <i class="si-copy-r"></i>
                            <span>{{ $task->mobile }}</span>
                        </span>
                            @if($task->email)
                                <span class="flex-row p-0 align-items-center gap-2 cursor-pointer" data-jsc="copy"
                                      data-value="{{ $task->email }}">
                                <i class="si-copy-r"></i>
                                <span>{{ $task->email }}</span>
                            </span>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">کاربر مربوطه</div>
                        <div class="flex-row p-0 align-items-center">
                            <img class="avatar" data-tooltip="{{ $task->username }}"
                                 src="{{ $task->user?->avatar_image_url ?? get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::AVATAR) }}">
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
                                 src="{{ $task->owner?->avatar_image_url ?? get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::AVATAR) }}">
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
                                     src="{{ $task->creator->avatar_image_url }}">
                                <span>{{ $task->creator->display_name }}</span>
                            @else
                                <img class="avatar" data-tooltip="{{ config('user.system_name') }}"
                                     src="{{ get_default_media(\App\Core\Media\Enums\MediaDefaultReplacementEnum::WORKFLOW_CREATOR_AVATAR) }}">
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
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">وضعیت</div>
                        <span class="p-0 {{ $task->state->position->textColor() }}">{{ $task->state->name_fa }}</span>
                    </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-6">
                    <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                        <div class="header p-0 t-subtitle fw-400 lh-1-5">اولویت</div>
                        <span class="p-0 {{ $task->priority->textColor() }}">{{ $task->priority->toPersian() }}</span>
                    </div>
                </div>
                @if($task->current_success_probability)
                    <div class="col-xxl-3 col-xl-4 col-6">
                        <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                            <div class="header p-0 t-subtitle fw-400 lh-1-5">احتمال موفقیت</div>
                            <div class="p-0 d-flex align-items-center gap-2 flex-row">
                                <span class="radio-image info"
                                      style="background-image: url({{ $task->current_success_probability->toImage() }}) !important;opacity: 1 !important;"></span>
                                <span>{{ $task->current_success_probability->toPersian() }}</span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <div class="row">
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
                    </div>
                </div>

                <div class="col-12">
                    <div class="row align-items-stretch">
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
                    </div>
                </div>

                @if(!$workflow->variables->isEmpty())
                    @foreach($workflow->variables as $variable)
                        <div class="col-md-6 col-12">
                            <div class="card gap-0 bg-secondary-3 px-3 pt-2 pb-1 h-100">
                                <div class="header p-0 t-subtitle fw-400 lh-1-5">{{ $variable->name_fa }}</div>
                                <span class="p-0">{{ $task->getVariableValue($variable) }}</span>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

    </div>
</div>
