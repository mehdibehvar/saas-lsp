@php($filter = request('filter'))
<section class="px-0">
    <div class="header bg-primary-10 py-0 pe-0">
        <div class="dropdown card-info d-md-none">
            <div href="" class="item active select dropdown-arrow">
                    <span class="title fw-900 ps-2">
                        {{ $workflow->name_fa }}
                        <span class="xs badge-primary bg-primary-30 rounded me-2">{{ to_persian(rand(1,100)) }}</span>
                    </span>
            </div>
            <div class="menu">
                @foreach($relatedWorkflow as $id => $name)
                    <a href="" class="{{ $workflow->id == $id ? 'active' : '' }}">
                        {{ $name }}
                        <span class="xs badge-primary bg-primary-30 rounded me-auto">{{ to_persian(rand(1,100)) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
        <div class="card-info d-none d-md-flex">
            @foreach($relatedWorkflow as $id => $name)
                <a href="" class="item {{ $workflow->id == $id ? 'active' : '' }}">
                    <span class="title fw-700">
                        {{ $name }}
                        <span class="xs badge-primary bg-primary-30 rounded me-2">{{ to_persian(rand(1,100)) }}</span>
                    </span>
                </a>
            @endforeach
        </div>
        <button class="btn-white icon me-auto" onclick="toggleClass(this, '.board-list.toggle', 'active')">
            <i class="si-search-r"></i>
        </button>
    </div>
    <div class="content padding-x bg-primary-13 ">
        <div class="row">
            <div class="col-lg-5 col-9 d-flex gap-2">
                <form action="{{ url()->current() }}" class="sticky-action bottom-start position-relative start-0 bottom-0 p-0">
                    @if(request()->has('showAny'))
                        <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                    @endif
                    <button type="button" class="sm action-btn btn-white si-filter-2 w-100"></button>
                    <div class="action-content card md p-4 gap-1">
                        <div class="p-0 gap-1">
                            <input type="hidden" name="filter" value="custom_date">
                            <select name="related_to" class="select2-sm related_to">
                                <option value="">انتخاب محصول</option>
                                @if(request()->has('course') && isset($relatedTo))
                                    <option value="{{ request('course') }}"
                                    >{{ $relatedTo->title ?? $relatedTo->name_fa ?? ($relatedTo->title_fa ?? null) }}</option>
                                @endif
                            </select>
                            <div class="d-flex gap-1 flex-column flex-sm-row">
                                <input type="text" name="from_date" value="{{request('from_date')}}" class="w-100 w-md-50 datepicker sm ltr text-center" placeholder="از تاریخ">
                                <input type="text" name="to_date" value="{{request('to_date')}}" class="w-100 w-md-50 datepicker sm ltr text-center" placeholder="تا تاریخ">
                            </div>
                            <input class="sm mb-3" type="text" placeholder="جستجو کنید ...">
                            <div class="d-flex gap-1">
                                <button class="btn-primary sm w-50">اعمال فیلتر</button>
                                <button class="btn-danger sm w-50">حذف فیلتر</button>
                            </div>
                        </div>
                    </div>
                </form>
                <form action="{{ url()->current() }}" data-jsc="submit-onChange">
                    @if(request()->has('showAny'))
                        <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                    @endif
                    <select name="filter" class="sm select2-sm-solid">
                        <option></option>
                        <option {{ $filter == 'today' ? 'selected' : '' }} value="today">تسک‌های امروز</option>
                        <option {{ $filter == 'tomorrow' ? 'selected' : '' }} value="tomorrow">تسک‌های فردا</option>
                        <option {{ $filter == 'current_week' ? 'selected' : '' }} value="current_week">تسک‌های هفته کنونی</option>
                        <option {{ $filter == 'nextSevenDays' ? 'selected' : '' }} value="nextSevenDays">تسک‌های هفت روز آینده</option>
                        <option {{ $filter == 'nextThirtyDays' ? 'selected' : '' }} value="nextThirtyDays">تسک‌های سی روز آینده</option>
                        <option {{ $filter == 'delayed_to_a_week' ? 'selected' : '' }} value="delayed_to_a_week">
                            تسک‌های بیش از 7 روز عقب افتاده
                        </option>
                        <option {{ $filter == 'delayed_to_a_month' ? 'selected' : '' }} value="delayed_to_a_month">
                            تسک‌های بیش از 30 روز عقب افتاده
                        </option>
                    </select>
                </form>
                @if(has_min_access(\App\Core\Access\Enums\RoleLevel::Supervisor, 'bpms', $currentUser))
                    @if(request('showAny') == 1)
                        <a class="btn-white sm"
                           href="{{ route('bpms.workflow.screen', array_merge(request()->all(), ['workflow' => $workflow->id, 'showAny' => 0])) }}">
                            <span class="d-none d-sm-flex ms-neg-6">تسک‌های</span> من
                        </a>
                    @else
                        <a class="btn-white sm"
                           href="{{ route('bpms.workflow.screen', array_merge(request()->all(), ['workflow' => $workflow->id, 'showAny' => 1])) }}">
                            همه <span class="d-none d-sm-flex me-neg-6">تسک‌ها</span>
                        </a>
                    @endif
                @endif

            </div>
            <div class="col-lg-3 col-3 d-flex gap-2 me-auto justify-content-end">
                <button class="sm btn-success" data-tooltip="ایجاد تسک {{ $workflow->name_fa }}" data-jsc="modal#create_task">
                    <i class="si-plus-r"></i>
                    <span class="d-none d-sm-flex">جدید</span>
                </button>
                <button class="sm btn-white icon" data-jsc="modal#modal-generate-social-link">
                    <i class="si-link-2-r"></i>
                </button>
            </div>
        </div>
    </div>
</section>


