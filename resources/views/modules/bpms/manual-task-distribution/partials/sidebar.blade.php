<section class="sm position-relative overflow-hidden drawer-section">
    <div class="header p-0 card-info sticky-header">
        <span class="item py-1 w-100">
            <span class="title fw-700" id="tr-checkbox-count">
                ۰ تسک انتخاب شده
            </span>
            <div class="btn btn-circle sm si-filter-2 me-auto"
                 id="show-tasks-by-period"
                 data-tooltip="نمایش به تفکیک دوره"></div>
        </span>
    </div>
    <div class="content" style="height: calc(100vh - 65px - var(--navbar-height)) !important"
         data-simplebar data-simplebar-direction="rtl">
        <div class="d-flex align-items-stretch flex-column gap-4 w-100">

            <div class="d-block mb-neg-10"></div>

            <table id="tasks-by-period-result" class="striped primary header-sm mt-neg-20 d-none"></table>

            <form action="{{ safe_route('bpms.workflow.manualDistribution', $workflow->id) }}"
                  data-after-success="refresh" data-before-send="beforeDispatch"
                  data-jsc="ajax-form" method="post" data-after-failed="afterFailedDispatch"
                  class="d-flex align-items-stretch flex-column gap-3 w-100 padding-x mt-2 mt-sm-0">
                @csrf
                <input type="hidden" name="task_ids" value="">

                <select id="owner_candidates" name="owners[]" multiple
                        class="select2-template" data-template="simple-users"
                        data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}"
                        data-placeholder="دریافت کنندگان">
                </select>
                <select name="owner_selector" id="owner_selector"
                        data-placeholder="الگوریتم انتخاب دریافت کننده تسک" >
                    @foreach($ownerSelectors as $ownerSelector)
                        <option value="{{ $ownerSelector['value'] }}"
                            {{ $ownerSelector['value'] === $defaultOwnerSelector->value ? 'selected' : '' }}
                        >{{ $ownerSelector['to_persian'] }}</option>
                    @endforeach
                </select>
                <select name="datetime_selector" id="datetime_selector"
                        data-placeholder="الگوریتم انتخاب زمان توزیع" >
                    @foreach($datetimeSelectors as $datetimeSelector)
                        <option value="{{ $datetimeSelector['value'] }}"
                            {{ $datetimeSelector['value'] === $defaultTimeSelector->value ? 'selected' : '' }}
                        >{{ $datetimeSelector['to_persian'] }}</option>
                    @endforeach
                </select>
                <div class="col-12">
                    <label>
                        <input type="checkbox" name="pinned">
                        <span>پین شدن تسک‌ها</span>
                        <i data-tooltip="در صورتی که تسک پین شود الگوریتم های توزیع و تداخل پیگیری، تسک را نمی توانند از فرد بگیرد"
                           class="si-info text-secondary-70"></i>
                    </label>
                </div>
                <label class="mt-1 mb-3">
                    <input type="checkbox" name="verify">
                    از توزیع اطمینان دارم
                </label>
                <button class="btn-success sm w-100" type="submit">
                    توزیع
                    <i class="si-arrow-left-r"></i>
                </button>
            </form>
        </div>
    </div>
    <div id="form-task-disable">
        <i class="avatar xxl si-alert-circle"></i>
        <span class="t-title">شما هیچ تسکی انتخاب نکرده اید</span>
        <small class="t-subtitle mt-neg-10 text-white op-50 lh-2-25">از لیست روبرو حداقل یک تسک را انتخاب کنید تا فرم برای شما فعال شود</small>

    </div>
</section>
