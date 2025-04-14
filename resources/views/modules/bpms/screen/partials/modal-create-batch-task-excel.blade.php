<div class="modal sm" id="create-batch-task-excel">
    @php
        $unique_id = create_unique_id();
    @endphp
    <form action="{{ safe_route('core.bpms.api.admin.v3.task.import', $workflow->id) }}"
          method="post" class="card" data-jsc="ajax-form" enctype="multipart/form-data"
          data-after-failed="taskAfterFailedAction"
          data-without-toast="true">
        @csrf
        @method('PATCH')

        <div class="header">ایجاد تسک دسته‌جمعی از فایل اکسل</div>

        <div class="align-items-stretch">
            <div id="response-message"></div>
            <a href="{{ asset('/template/import/tasks.xlsx?v=2') }}" class="btn theme outline w-100 mb-4" style="--theme: #1d6f42">
                <img class="icon" width="30px" src="{{ Vite::asset('resources/assets/img/icons/excel.svg') }}" alt="">
                دریافت فایل نمونه اکسل استاندارد
            </a>

            <div class="errors-alert-box">
                <div class="errors-alert d-none alert bg-danger flex-column align-items-start gap-1"></div>
            </div>

            <label class="btn theme w-100 position-relative" style="--theme: #1d6f42">
                <i class="si-folder-upload"></i>
                انتخاب فایل اکسل
                <input type="file" name="excel" class="d-none" upload="false" required="required">
            </label>

            <select multiple data-placeholder="لیدها بین چه کسانی تقسیم شود؟"
                    name="owners[]" class="select2-template" data-template="simple-users"
                    data-class="" data-dropdown-class="b-0" required="required"
                    data-ajax_url="{{ safe_route('bpms.workflow.task.available.owners', $workflow->id) }}">
            </select>

            <select data-placeholder="محصول مرتبط" required="required"
                    name="related_product" class="select2-standard"
                    data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
            </select>

            <select name="dispatcher_duration" class="select2" required="required"
                    data-placeholder="بازه زمانی توزیع"
                    data-minimum-results-for-search="Infinity">
                <option value="">بازه زمانی توزیع</option>
                <option value="1">توزیع در ۱ ساعت</option>
                <option value="3">توزیع در ۳ ساعت</option>
                <option value="12">توزیع در ۱۲ ساعت</option>
                <option value="24">توزیع در ۱ روز</option>
                <option value="48">توزیع در ۲ روز</option>
                <option value="72">توزیع در ۳ روز</option>
                <option value="120">توزیع در ۵ روز</option>
                <option value="168">توزیع در ۷ روز</option>
                <option value="720">توزیع در ۳۰ روز</option>
            </select>
            <p class="fs-11 text-secondary-70" style="margin-top:-15px">بازه زمانی توزیع تنها بر روی ردیف‌هایی که تاریخ پیگیری و ساعت پیگیری آنها خالیست اعمال می‌شود.</p>

            <label>
                <input type="checkbox" name="pinned">
                <span>پین شدن تسک‌</span>
                <i data-tooltip="در صورتی که تسک پین شود الگوریتم های توزیع و تداخل پیگیری، تسک را نمی توانند از فرد بگیرد"
                   class="si-info text-secondary-70"></i>
            </label>

        </div>

        <div class="footer justify-content-between">
            <label>
                <input type="checkbox" name="verify" required>
                از ایجاد دسته‌جمعی تسک‌ها مطمئن هستم
            </label>
            <button class="btn-primary sm" type="submit">تایید و ارسال نهایی</button>
        </div>

    </form>
</div>
