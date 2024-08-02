<section class="px-0">
    <div class="header bg-primary-10 py-0 pe-0 ps-2">
        <div class="dropdown card-info d-md-none">
            <div class="item active select dropdown-arrow">
                <span class="title fw-900 ps-2">
                    {{ $workflow->name_fa }}
                    <span class="xs badge-primary bg-primary-30 rounded me-2">{{ to_persian($totalTasks) }}</span>
                </span>
            </div>
            <div class="menu">
                @foreach ($relatedWorkflows->where('id', '!=', $workflow->id) as $relatedWorkflow)
                    <a href="{{ safe_route('bpms.workflow.screen', array_merge(['workflow' => $relatedWorkflow->id], request()->all())) }}">
                        {{ $relatedWorkflow->name_fa }}
                        <span
                            class="xs badge-primary bg-primary-30 rounded me-auto">{{ to_persian($relatedWorkflow->tasks_count) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="card-info d-none d-md-flex">
            @foreach ($relatedWorkflows as $relatedWorkflow)
                <a href="{{ safe_route('bpms.workflow.screen', array_merge(['workflow' => $relatedWorkflow->id], request()->all())) }}"
                   class="item {{ $workflow->id == $relatedWorkflow->id ? 'active' : '' }}">
                    <span class="title fw-700">
                        {{ $relatedWorkflow->name_fa }}
                        <span
                            class="xs badge-primary bg-primary-30 rounded me-2">{{ to_persian($relatedWorkflow->tasks_count) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="me-auto">
            @if($userCanDistributeTheTask && $tasksCountWaitingForDistribution > 0)
                <a class="distribution-btn" href="{{ route('bpms.workflow.manualDistributionScreen', $workflow->id) }}">
                    <i class="si-arrows-expand-r fw-900 fs-22"></i>
                    <span>منتظر توزیع <span class="text-danger int">{{ $tasksCountWaitingForDistribution }}</span> تسک</span>
                </a>
            @endif

            @if(($emergencyTasksCount + $delayedTasksCount) > 0 )
                <button class="btn-circle transparent position-relative dropdown left ">
                    <span class="xs badge-danger rounded circle position-absolute"
                          style='top:2px;right:4px;font-feature-settings: "ss02";-moz-font-feature-settings: "ss02";'>
                        {{ $emergencyTasksCount + $delayedTasksCount }}
                    </span>
                    <i class="icon si-bell-r"></i>
                    <div class="menu lg  p-2">
                        <p class="alert-text">
                           <span style='font-feature-settings: "ss02";-moz-font-feature-settings: "ss02";'>
                            <i class="icon fs-20 si-alert-circle text-danger" style='display: inline-block;'></i>
                               @if(request('showAny', false) || request('owner', false))
                                   <span>
                                       <strong class="text-danger">{{ $emergencyTasksCount }}</strong> اورژانسی و
                                       <strong class="text-danger">{{ $delayedTasksCount }}</strong> تسک عقب افتاده است.
                                   </span>
                               @else
                                   <span>
                                    شما <strong class="text-danger">{{ $emergencyTasksCount }}</strong> تسک اورژانسی و <strong
                                           class="text-danger">{{ $delayedTasksCount }}</strong> تسک عقب افتاده دارید.
                                   لطفا آنها را با اولویت پیگیری کنید.
                                    </span>
                               @endif
                           </span>
                        </p>
                    </div>
                </button>
            @endif

            <a class="btn-circle transparent si-crosshair-r" data-tooltip="Focus mode"
               href="{{ safe_route('bpms.workflow.timeline', $workflow->type) }}"></a>
            <button class="btn-circle transparent si-search-r" type="button" data-tooltip="جستجو در همه تسک ها"
                    onclick="toggleClass(this, '.board-list.toggle', 'active')"></button>
        </div>
    </div>
    <div class="content bg-primary-13 p-2 pt-3">
        <div class="row align-items-center gx-2">
            <div class="col-lg-9">
                <div class="row gx-2">
                    <div class="col-xxl-4 col-lg-4 col-sm-5 d-flex gap-2">
                        <form action="{{ url()->current() }}"
                              class="sticky-action bottom-start position-relative start-0 bottom-0">
                            @if (request()->has('showAny'))
                                <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                            @endif
                            <button type="button" class="sm action-btn btn-white si-filter-2 w-100"></button>
                            <div class="action-content card md p-4 gap-1">
                                <div class="p-0 gap-1">
                                    <select data-ajax_url="{{ safe_route('getAvailableForPurchase') }}" data-class="sm"
                                            class="related_to select2-standard" data-placeholder="انتخاب محصول">
                                        @if (!empty($relatedEntity))
                                            <option value="{{ $relatedEntity->id }}" selected
                                            >{{ $relatedEntity->title ?? ($relatedEntity->name_fa ?? ($relatedEntity->title_fa ?? null)) }}</option>
                                        @endif
                                    </select>
                                    <select name="failureReason" class="select2-sm" data-placeholder="انتخاب دلیل شکست">
                                        <option value=""></option>
                                        @foreach ($workflow->failureReasons as $failureReason)
                                            <option
                                                {{ request('failureReason') == $failureReason->id ? 'selected' : '' }}
                                                value="{{ $failureReason->id }}">{{ $failureReason->reason }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="entity_type" value="{{ $relatedEntity->id ?? '' }}">
                                    <input type="hidden" name="entity_id" value="{{ $relatedEntity->tableName ?? '' }}">
                                    <div class="d-flex gap-1 flex-column flex-sm-row">
                                        <input type="text" name="from_date" value="{{ request('from_date') }}"
                                               class="datepicker w-100 w-md-50 sm ltr text-center"
                                               placeholder="از تاریخ">
                                        <input type="text" name="to_date" value="{{ request('to_date') }}"
                                               class="datepicker w-100 w-md-50 sm ltr text-center"
                                               placeholder="تا تاریخ">
                                    </div>
                                    <input class="sm mb-3" type="text" name="s" placeholder="جستجو کنید ...">
                                    <div class="d-flex gap-1">
                                        <button type="submit" class="btn-primary sm w-50">اعمال فیلتر</button>
                                        <a href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}"
                                           class="btn-danger sm w-50">حذف
                                            فیلتر</a>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form action="{{ url()->current() }}" data-jsc="submit-onChange" class="flex-grow-1">
                            @if (request()->has('showAny'))
                                <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                            @endif
                            <select name="date_range" class="sm select2-sm-solid">
                                @foreach ($allDateRanges as $value => $label)
                                    <option {{ $dateRangeParam == $value ? 'selected' : '' }}
                                            value="{{ $value }}">{{ $label }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                    <div class="col-xxl-8 col-lg-8 col-sm-7 gap-2">
                        <div class="flex-grow-1 row gx-2">
                            @if($userHaveMinAccessSupervisor)
                                <div class="col-xxl-5 col-lg-6 col-md-5 col-7">
                                    <form action="{{ url()->current() }}" data-jsc="submit-onChange">
                                        <input type="hidden" name="showAny" value="1">
                                        <select data-placeholder="پیگیری کننده‌ها" name="owner"
                                                class="select2-template" data-template="simple-users"
                                                data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}"
                                                data-class="sm b-0" data-dropdown-class="b-0">
                                            @if (!is_null($owner))
                                                <option value="{{ $owner->id }}"
                                                        selected>{{ $owner->display_name }}</option>
                                            @endif
                                        </select>
                                    </form>
                                </div>
                                <div class="col-xxl-3 col-lg-4 col-md-4 col-5">
                                    @if (request('showAny') == 1)
                                        <a class="btn-white sm w-100"
                                           href="{{ safe_route('bpms.workflow.screen', array_merge(request()->except('owner'), ['workflow' => $workflow->id, 'showAny' => 0])) }}">
                                            <span class="d-none d-sm-flex ms-neg-6">تسک‌های</span> من
                                        </a>
                                    @else
                                        <a class="btn-white sm icon w-100"
                                           href="{{ safe_route('bpms.workflow.screen', array_merge(request()->except('owner'), ['workflow' => $workflow->id, 'showAny' => 1])) }}">
                                            همه <span class="d-none d-sm-flex me-neg-6">تسک‌ها</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                            @if (($filterCount = count(array_filter(request()->except(['menu'])))) > 0)
                                <div class="col-lg-2 col-md-3 d-none d-md-flex">
                                    <a class="sm btn btn-outline-danger w-100"
                                       href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}">
                                        <span class="pi-align-left fa-number">{{ $filterCount }} فیلتر</span>
                                        <i class="si-cross-r"></i>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 d-flex gap-2 justify-content-end">
                @if (($filterCount = count(array_filter(request()->except(['menu'])))) > 0)
                    <div class="col-lg-2 col-md-3 d-md-none ms-auto">
                        <a class="sm btn btn-outline-danger w-100"
                           href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}">
                            <span class="pi-align-left fa-number">{{ $filterCount }} فیلتر</span>
                            <i class="si-cross-r"></i>
                        </a>
                    </div>
                @endif

                @if($canInsertTasks)
                    <button class="sm btn-white icon" data-tooltip="ایجاد تسک دسته‌جمعی از فایل اکسل"
                            data-jsc="modal#create-batch-task-excel">
                        <i class="si-import-r"></i>
                    </button>
                @endif

                <button class="sm btn-success" data-tooltip="ایجاد تسک {{ $workflow->name_fa }}"
                        data-jsc="modal#create_task">
                    <i class="si-plus-r"></i>
                    <span class="d-none d-sm-flex">جدید</span>
                </button>
                <button class="sm btn-white si-link-2-r" data-jsc="modal#modal-generate-social-link">
                </button>
                <button class="sm btn-white icon collapse-all-tasks" data-tooltip="بستن همه تسک‌ها">
                    <i class="si-maximize-2-flipped-r"></i>
                    <i class="d-none si-maximize-flipped-r"></i>
                </button>
            </div>
        </div>
    </div>
</section>

<style>
    .distribution-btn {
        padding: 12px 20px;
        border-radius: 100px;
        background-color: var(--warning);
        background-image: radial-gradient(93% 87% at 87% 89%, rgba(0, 0, 0, 0.23) 0%, transparent 86.18%), radial-gradient(66% 87% at 26% 20%, rgba(255, 255, 255, 0.41) 0%, rgba(255, 255, 255, 0) 69.79%, rgba(255, 255, 255, 0) 100%);
        font-weight: bold;
        border: 0;
        font-size: 14px;
        -webkit-user-select: none;
        touch-action: manipulation;
        cursor: pointer;
    }

    .distribution-btn .int {
        font-size: 20px;
    }

    .distribution-btn i, .distribution-btn span {
        vertical-align: middle;
    }
</style>
