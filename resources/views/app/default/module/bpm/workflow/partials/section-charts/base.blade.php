<div class="line-separator mt-xl">
    نمودارها و گزارش‌ها
    <span class="badge-secondary-light sm me-auto">{{ $workflow->reports_count_in_persian }} مورد</span>
</div>
@relativeInclude('_form-add-chart')
<div class="list-row head">
    <div class="content align-items-center">
        <div class="list-col">
            <span class="title">نوع</span>
        </div>
        <i class="separator si-chart-pie op-0"></i>
        <div class="list-col">
            <span class="title">فیلد</span>
        </div>
        <div class="list-col">
            <span class="title">برچسب</span>
        </div>
        <div class="list-col">
            <span class="title">موجودیت</span>
        </div>
        <div class="list-col">
            <span class="title">تابع</span>
        </div>
        <div class="list-col">
            <span class="title">دسته بندی</span>
        </div>
        <div class="list-col">
            <span class="title">گزارش به صورت</span>
        </div>
    </div>
</div>
@foreach ($workflow->reports as $report)
    @relativeInclude('_chart-item')
@endforeach

<button class="w-100 sm">
    <i class="si-chevron-down-r"></i>
    نمایش همه
</button>
