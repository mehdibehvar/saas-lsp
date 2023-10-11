@php($filter = request('filter'))
<section class="px-0">
    <div class="header bg-primary-10 py-0 pe-0">
        <div class="card-info">
            @foreach($relatedWorkflow as $id => $name)
                <a href="" class="item {{ $workflow->id == $id ? 'active' : '' }}">
                    <span class="title fw-900">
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
            <div class="col-2-5 d-flex gap-2">
                <div class="sticky-action bottom-start position-relative start-0 bottom-0">
                    <button class="sm action-btn btn-white si-filter-2"></button>
                    <div class="action-content card md">
                        <div class="card-info">
                            <div class="tab active">
                                <span class="title">فیلتر کردن پیگیری‌ها</span>
                            </div>
                        </div>
                        <div>
                            <div class="d-flex flex-column gap-1">
                                <form action="{{ url()->current() }}">
                                    @if(request()->has('showAny'))
                                        <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                                    @endif

                                    <select name="related_to" class="select2-sm related_to">
                                        <option value="">انتخاب محصول</option>
                                        @if(request()->has('course') && isset($relatedTo))
                                            <option value="{{ request('course') }}"
                                            >{{ $relatedTo->title ?? $relatedTo->name_fa ?? ($relatedTo->title_fa ?? null) }}</option>
                                        @endif
                                    </select>

                                    <div class="input-group sm">
                                        <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="{{ old('s') ?? request('s') }}">
                                        <button class="sm si-search-r"></button>
                                    </div>

                                    <input type="hidden" name="filter" value="custom_date">

                                    <div class="d-flex gap-1 flex-column flex-sm-row">
                                        <div class="col-lg-6">
                                            <input type="text" name="from_date" value="{{request('from_date')}}" class="datepicker sm ltr text-center" placeholder="از تاریخ">
                                        </div>
                                        <div class="col-lg-6">
                                            <input type="text" name="to_date" value="{{request('to_date')}}" class="datepicker sm ltr text-center" placeholder="تا تاریخ">
                                        </div>
                                    </div>
                                    <button class="btn-primary sm w-100 mt-3">اعمال فیلتر</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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
            </div>
            <div class="col-3 d-flex gap-2 me-auto justify-content-end">
                <button class="sm btn-success" data-tooltip="ایجاد تسک {{ $workflow->name_fa }}" data-jsc="modal#create_task">
                    <i class="si-plus-r"></i>
                    جدید
                </button>
                <button class="sm btn-white icon">
                    <i class="si-link-2-r"></i>
                </button>
            </div>
        </div>
    </div>
</section>
