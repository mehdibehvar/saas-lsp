<div class="line-separator mt-xl">
    نمودارها و گزارش‌ها
    <span class="badge-secondary-light sm me-auto"><?=PERSIAN_NUMBER(rand(1,40)).' مورد'?></span>
</div>
{{--@relativeInclude('partials.section-charts._form-add-chart')--}}
@relativeInclude('_form-add-chart')
<div class="list-row head">
    <div class="content align-items-center">
        <div class="list-col">
            <span class="title">نوع</span>
        </div>
        <i class="separator si-chart-pie op-0"></i>
        <div class="list-col">
            <span class="title">لیبل‌ها</span>
        </div>
        <div class="list-col">
            <span class="title">موجودیت</span>
        </div>
        <div class="list-col">
            <span class="title">فیلد</span>
        </div>
        <div class="list-col">
            <span class="title">تابع</span>
        </div>
        <div class="list-col">
            <span class="title">جمع بندی</span>
        </div>
    </div>
</div>
@for ($i = 1; $i <= 5; $i++)
{{--    @relativeInclude('partials.section-charts._chart-item')--}}
    @relativeInclude('_chart-item')
@endfor

<button class="w-100 sm">
    <i class="si-chevron-down-r"></i>
    نمایش همه
</button>
