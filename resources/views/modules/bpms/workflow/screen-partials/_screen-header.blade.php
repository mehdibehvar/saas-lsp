@php($filter = request('filter', 'today'))
<div class="col-lg-4 col-md-4 col-sm-5">
    <div class="row">
        <div class="col-4 px-1">
            <form action="{{ url()->current() }}" data-jsc="submit-onChange">
                <input type="hidden" name="filter" value="{{ request('filter') }}">
                <input type="hidden" name="s" value="{{ request('s') }}">
                @if(request()->has('showAny'))
                    <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                @endif
                <select name="type" class="sm border-0">
                    @foreach($relatedWorkflow as $id => $name)
                        <option {{ $workflow->id == $id ? 'selected' : '' }} value="{{ $id }}">{{ $name }}</option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="col-4 px-1">
            <form action="{{ url()->current() }}" data-jsc="submit-onChange">
                <input type="hidden" name="s" value="{{ request('s') }}">
                @if(request()->has('showAny'))
                    <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                @endif
                <select name="filter" class="sm border-0">
                    <option {{ $filter == 'today' ? 'selected' : '' }} value="today">تسک‌های امروز</option>
                    <option {{ $filter == 'yesterday' ? 'selected' : '' }} value="yesterday">تسک‌های دیروز</option>
                    <option {{ $filter == 'tomorrow' ? 'selected' : '' }} value="tomorrow">تسک‌های فردا</option>
                    <option {{ $filter == 'current_week' ? 'selected' : '' }} value="current_week">تسک‌های هفته کنونی
                    </option>
                    <option {{ $filter == 'previous_week' ? 'selected' : '' }} value="previous_week">تسک‌های هفته قبل
                    </option>
                    <option {{ $filter == 'next_week' ? 'selected' : '' }} value="next_week">تسک‌های هفته بعد</option>
                    <option {{ $filter == 'previous_month' ? 'selected' : '' }} value="previous_month">تسک‌های ماه قبل
                    </option>
                    <option {{ $filter == 'next_month' ? 'selected' : '' }} value="next_month">تسک‌های ماه بعد</option>
                    <option {{ $filter == 'delayed_to_a_week' ? 'selected' : '' }}
                            value="delayed_to_a_week">تسک‌های عقب افتاده تا یک هفته
                    </option>
                    <option {{ $filter == 'delayed_to_a_month' ? 'selected' : '' }}
                            value="delayed_to_a_month">تسک‌های عقب افتاده تا یک ماه
                    </option>
                    <option {{ $filter == 'delayed_for_more_than_a_month' ? 'selected' : '' }}
                            value="delayed_for_more_than_a_month">تسک‌های عقب افتاده بیش از یک ماه
                    </option>
                </select>
            </form>
        </div>
        <div class="col-4 px-1">
            <form action="{{ url()->current() }}" data-jsc="submit-onChange">
                <input type="hidden" name="filter" value="{{ request('filter') }}">
                <input type="hidden" name="s" value="{{ request('s') }}">
                @if(request()->has('showAny'))
                    <input type="hidden" name="showAny" value="{{ request('showAny') }}">
                @endif

                <select name="related_to" class="sm related_to">
                    <option value="">مربوط به</option>
                    @if(request()->has('course') && isset($relatedTo))
                        <option value="{{ request('course') }}"
                        >{{ $relatedTo->title ?? $relatedTo->name_fa ?? ($relatedTo->title_fa ?? null) }}</option>
                    @endif
                </select>
            </form>
        </div>
    </div>
</div>

<form class="col-lg-2 col-md-4 col-sm-5 sm px-1" action="{{ url()->current() }}" method="get">
    <input type="hidden" name="filter" value="{{ request('filter') }}">
    <input type="hidden" name="related_to" value="{{ request('related_to') }}">
    @if(request()->has('showAny'))
        <input type="hidden" name="showAny" value="{{ request('showAny') }}">
    @endif

    <div class="input-group sm border-0">
        <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="{{ old('s') ?? request('s') }}">
        <button class="sm si-search-r"></button>
    </div>
</form>

<div class="col-lg-6 col-md-4 col-sm-2 align-items-center d-flex justify-content-end gap-5 pe-0 ps-1">
    @if(has_min_access(\App\Core\Access\Enums\RoleLevel::Supervisor, 'bpms', $currentUser))
        @if(request('showAny') == 1)
            <a class="sm"
               href="{{ route('bpms.workflow.screen', array_merge(request()->all(), ['workflow' => $workflow->id, 'showAny' => 0])) }}">تسک‌های
                من</a>
        @else
            <a class="sm"
               href="{{ route('bpms.workflow.screen', array_merge(request()->all(), ['workflow' => $workflow->id, 'showAny' => 1])) }}">همه
                تسک‌ها</a>
        @endif
    @endif
    <div class="text-secondary-50 d-none d-lg-flex">
        <span>امروز،</span>
        <span class="fa-number ms-2">{{ nice_date(now()) }}</span>
        (<span class="text-secondary fa-number">{{ $workflow->tasks_count }} تسک</span>)
    </div>
    <button class="sm btn-primary left w-100 w-sm-fit mb-2 mt-3 m-sm-0" data-jsc="modal#create_task">
        <i class="si-plus-r"></i><span>ایجاد تسک {{ $workflow->name_fa }}</span>
    </button>
</div>
