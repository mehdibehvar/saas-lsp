<div class="line-separator mt-xl">
    متغیرهای فرایند
    <span class="badge-secondary-light sm me-auto"><?= $workflow->vars_count_in_persian . ' مورد' ?></span>
</div>
@relativeInclude('_form-add-variable')
<div class="list-row head">
    <div class="content align-items-center">
        <div class="list-col">
            <span class="title">نوع</span>
        </div>
        <i class="separator si-chart-pie op-0"></i>
        <div class="list-col">
            <span class="title">عنوان فارسی</span>
        </div>
        <div class="list-col">
            <span class="title">عنوان انگلیسی</span>
        </div>
        <div class="list-col">
            <span class="title">نقش های اعتبار سنجی</span>
        </div>
        <div class="list-col flex-grow-1">
            <span class="title">توضیحات</span>
        </div>
    </div>
</div>
@foreach ($workflow->vars as $var)
    @relativeInclude('_variable-item')
@endforeach
<button class="w-100 sm">
    <i class="si-chevron-down-r"></i>
    نمایش همه
</button>
