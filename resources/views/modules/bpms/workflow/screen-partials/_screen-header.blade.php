<div class="col-lg-2 col-md-4 col-sm-5">
    <form action="{{ route('bpms.workflow.toScreen') }}" data-jsc="submit-onChange">
        <select name="type" class="sm border-0">
            <option value="">انتخاب فرایند</option>
            @foreach($relatedWorkflow as $id => $name)
                <option {{ $workflow->id == $id ? 'selected' : '' }} value="{{ $id }}">{{ $name }}</option>
            @endforeach
        </select>
    </form>
</div>
<div class="col-lg-2 col-md-4 col-sm-5">
    <form action="{{ url()->current() }}" data-jsc="submit-onChange">
        <select name="filter" class="sm border-0">
            <option value="">فیلتر</option>
            <option {{ request('filter') == 'today' ? 'selected' : '' }}
                    value="today">تسک‌های امروز</option>
            <option {{ request('filter') == 'tomorrow' ? 'selected' : '' }}
                    value="tomorrow">تسک‌های فردا</option>
            <option {{ request('filter') == 'delayed_to_a_week' ? 'selected' : '' }}
                    value="delayed_to_a_week">تسک‌های عقب افتاده تا یک هفته</option>
            <option {{ request('filter') == 'delayed_to_a_month' ? 'selected' : '' }}
                    value="delayed_to_a_month">تسک‌های عقب افتاده تا یک ماه</option>
            <option {{ request('filter') == 'delayed_for_more_than_a_month' ? 'selected' : '' }}
                    value="delayed_for_more_than_a_month">تسک‌های عقب افتاده بیش از یک ماه</option>
        </select>
    </form>
</div>
<form class="col-lg-2 col-md-4 col-sm-5 sm" action="" method="get">
    <div class="input-group sm border-0">
        <input class="sm" type="text" name="s" placeholder="جستجو کنید..." value="{{ old('s') ?? request('s') }}">
        <button class="sm si-search-r"></button>
    </div>
</form>
<div class="col-lg-6 col-md-4 col-sm-2 align-items-center d-flex justify-content-end gap-5 pe-0">
    <div class="t-title text-secondary-50 d-none d-lg-flex">
        <span>امروز،</span>
        <span class="fa-number">{{ verta()->format('%d %B Y') }}</span>
        <span>(</span>
        <span class="text-secondary fa-number">{{ $workflow->tasks_count }}</span>
        <span class="text-secondary">تسک</span>
        <span>)</span>
    </div>
    <button class="sm btn-primary left w-100 w-sm-fit mb-2 mt-3 m-sm-0" data-jsc="modal#create_task">
        <i class="si-plus-r"></i><span>ایجاد تسک {{ $workflow->name_fa }}</span>
    </button>
</div>
