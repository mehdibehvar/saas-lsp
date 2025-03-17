<section class="px-0">
    <div class="header bg-primary-10 py-0 pe-0 ps-2">
        <div class="dropdown card-info d-md-none">
            <div class="item active select dropdown-arrow">
                <span class="title fw-900 ps-2">
                    {{ $workflow->name_fa }}
                    <span class="xs badge-primary bg-primary-30 rounded me-2">
                        {{ $relatedWorkflows->where('id', '=', $workflow->id)->first()->tasks_count }}
                    </span>
                </span>
            </div>
            <div class="menu">
                @foreach ($relatedWorkflows->where('id', '!=', $workflow->id) as $relatedWorkflow)
                    <a
                        href="{{ safe_route('bpms.workflow.screen', array_merge(['workflow' => $relatedWorkflow->id], request()->all())) }}">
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
            @if($userCanDistributeTheTask && $tCWaitingForDispatch > 0)
                <a class="distribution-btn" href="{{ route('bpms.workflow.manualDistributionScreen', $workflow->id) }}">
                    <i class="si-arrows-expand-r fw-900 fs-22"></i>
                    <span>منتظر توزیع <span class="text-danger int">{{ $tCWaitingForDispatch }}</span> تسک</span>
                </a>
            @endif

            @relativeInclude('alert-box')

            <a class="btn-circle transparent si-crosshair-r" data-tooltip="Focus mode"
                href="{{ safe_route('bpms.workflow.timeline', $workflow->type) }}"></a>
            <button class="btn-circle transparent si-search-r" type="button" data-tooltip="جستجو در همه تسک ها"
                onclick="toggleClass(this, '.board-list.toggle', 'active');$('form input[name=s]').focus()"></button>
        </div>
    </div>
    <div class="content bg-primary-13 p-2 pt-3">
        <div class="row align-items-center gx-2">
            <div class="col-lg-8">
                <div class="row gx-2">
                    <div class="flex-grow-1 row gx-2">
                        <div class="col-xxl-4 col-lg-6 col-md-5 col-7 d-flex gap-2">
                            <form action="{{ url()->current() }}"
                                class="sticky-action bottom-start position-relative start-0 bottom-0">
                                @if (request()->has('showAny'))
                                    <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                                @endif
                                <button type="button" class="sm action-btn btn-white si-filter-2 square"></button>
                                <div class="action-content card md p-4 gap-1">
                                    <div class="p-0 gap-1">
                                        <select data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"
                                            data-class="sm" class="related_to select2-standard"
                                            data-placeholder="انتخاب محصول">
                                            @if (!empty($relatedEntity))
                                                <option value="{{ $relatedEntity->tableName . ',' . $relatedEntity->id }}"
                                                    selected>
                                                    {{ $relatedEntity->title ?? ($relatedEntity->name_fa ?? ($relatedEntity->title_fa ?? null)) }}
                                                </option>
                                            @endif
                                        </select>
                                        <select name="failureReason" class="select2-sm"
                                            data-placeholder="انتخاب دلیل شکست">
                                            <option value=""></option>
                                            @foreach ($workflow->failureReasons as $failureReason)
                                                <option {{ request('failureReason') == $failureReason->id ? 'selected' : '' }}
                                                    value="{{ $failureReason->id }}">{{ $failureReason->reason }}</option>
                                            @endforeach
                                        </select>
                                        <input type="hidden" name="entity_type" value="{{ $relatedEntity->id ?? '' }}">
                                        <input type="hidden" name="entity_id"
                                            value="{{ $relatedEntity->tableName ?? '' }}">
                                        <select name="successProbability" class="select2-sm"
                                                data-placeholder="احتمال موفقیت">
                                            <option value=""></option>
                                            @foreach ($successProbabilities as $successProbability)
                                                <option {{ request('successProbability') == $successProbability->value ? 'selected' : '' }}
                                                        value="{{ $successProbability->value }}">{{ $successProbability->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                        <select name="priority" class="select2-sm"
                                                data-placeholder="انتخاب اولویت">
                                            <option value=""></option>
                                            @foreach ($taskPriority as $priority)
                                                <option {{ request('priority') == $priority->value ? 'selected' : '' }}
                                                        value="{{ $priority->value }}">{{ $priority->toPersian() }}</option>
                                            @endforeach
                                        </select>
                                        <select name="userRequestCount" class="select2-sm"
                                                data-placeholder="تعداد درخواست کاربر">
                                            <option value=""></option>
                                            <option {{ request('userRequestCount') == 1 ? 'selected' : '' }} value="1">یک بار</option>
                                            <option {{ request('userRequestCount') == 2 ? 'selected' : '' }} value="2">دو بار</option>
                                            <option {{ request('userRequestCount') == 3 ? 'selected' : '' }} value="3">سه بار</option>
                                            <option {{ request('userRequestCount') == -1 ? 'selected' : '' }} value="-1">بیش از سه بار</option>
                                        </select>
                                        <div class="d-flex gap-1 flex-column flex-sm-row">
                                            <input type="text" name="from_date" value="{{ request('from_date') }}"
                                                class="datepicker w-100 w-md-50 sm ltr text-center"
                                                placeholder="از تاریخ">
                                            <input type="text" name="to_date" value="{{ request('to_date') }}"
                                                class="datepicker w-100 w-md-50 sm ltr text-center"
                                                placeholder="تا تاریخ">
                                        </div>
                                        <input class="sm mb-3" type="text" name="s" placeholder="جستجو کنید ..."
                                            value="{{ request('s') }}">
                                        <div class="d-flex gap-1">
                                            <button type="submit" class="btn-primary sm w-50">اعمال فیلتر</button>
                                            <a href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}"
                                                class="btn-danger sm w-50">حذف
                                                فیلتر</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            @if($userHaveMinAccessSupervisor)
                                <form class="flex-grow-1" action="{{ url()->current() }}" data-jsc="submit-onChange">
                                    <input type="hidden" name="showAny" value="1">
                                    <select data-placeholder="پیگیری کننده‌ها" name="owner" class="select2-template"
                                        data-template="simple-users"
                                        data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}"
                                        data-class="sm b-0" data-dropdown-class="b-0">
                                        @if (!is_null($owner))
                                            <option value="{{ $owner->id }}" selected>{{ $owner->display_name }}</option>
                                        @endif
                                    </select>
                                </form>
                            @endif
                        </div>

                        @if($userHaveMinAccessSupervisor)
                            <div class="col-xxl-2 col-lg-4 col-md-4 col-5">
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
                                <a class="sm btn btn-outline-danger w-100 remove-filters"
                                    href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}">
                                    <span class="pi-align-left fa-number">{{ $filterCount }} فیلتر</span>
                                    <i class="si-cross-r"></i>
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-4 d-flex gap-2 justify-content-end">
                @if (($filterCount = count(array_filter(request()->except(['menu'])))) > 0)
                    <div class="col-md-3 d-md-none ms-auto">
                        <a class="sm btn btn-outline-danger w-100"
                            href="{{ safe_route('bpms.workflow.screen', $workflow->id) }}">
                            <span class="pi-align-left fa-number">{{ $filterCount }} فیلتر</span>
                            <i class="si-cross-r"></i>
                        </a>
                    </div>
                @endif
                <form class="input-group sm solid" action="{{ url()->current() }}" data-jsc="submit-onChange">
                    @foreach(request()->except('scope') as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                    <select name="scope" class="select2" data-class="sm b-0 solid" data-dropdown-class="b-0">
                        @foreach($taskScopes as $scope)
                            <option {{ $taskScopeValue === $scope ? 'selected' : '' }} value="{{ $scope->value }}">
                                {{ $scope->toPersian() }}
                            </option>
                        @endforeach
                    </select>
                </form>

                @if($canImportTasks)
                    <button class="sm btn-white square icon-base-size" data-tooltip="ایجاد تسک دسته‌جمعی از فایل اکسل"
                        data-jsc="modal#create-batch-task-excel">
                        <i class="si-import-r icon"></i>
                    </button>
                @endif

                <button class="sm btn-success icon-base-size flex-shrink-0"
                    data-tooltip="ایجاد تسک {{ $workflow->name_fa }}" data-jsc="modal#create_task">
                    <i class="si-plus-r"></i>
                    <span class="d-none d-sm-flex">جدید</span>
                </button>
                <button class="sm btn-white square icon-base-size" data-jsc="modal#modal-generate-social-link">
                    <i class="icon si-link-2-r"></i>
                </button>
                <button class="square sm btn-white icon-base-size collapse-all-tasks" data-tooltip="بستن همه تسک‌ها">
                    <i class="si-maximize-2-flipped-r icon"></i>
                    <i class="d-none si-maximize-flipped-r icon"></i>
                </button>
            </div>
        </div>
    </div>
</section>
