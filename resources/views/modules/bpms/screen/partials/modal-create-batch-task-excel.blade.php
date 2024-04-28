<div class="modal sm" id="create-batch-task-excel">
    <form action="{{ safe_route('bpms.workflow.insert.tasks', $workflow->id) }}"
          method="post" class="card" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="header">ایجاد تسک دسته‌جمعی از فایل اکسل</div>

        <div class="align-items-stretch">

            <a href="{{ asset('/template/import/tasks.csv') }}" class="btn theme outline w-100 mb-4" style="--theme: #1d6f42">
                <img class="icon" width="30px" src="{{ Vite::asset('resources/assets/img/icons/excel.svg') }}" alt="">
                دریافت فایل نمونه اکسل استاندارد
            </a>

            <label class="btn theme w-100 position-relative" style="--theme: #1d6f42">
                <i class="si-folder-upload"></i>
                انتخاب فایل اکسل
                <input type="file" name="excel" class="d-none">
            </label>

            <select multiple data-placeholder="افراد دریافت کننده تسک"
                    name="owners[]" class="select2-standard" data-class="" data-dropdown-class="b-0"
                    data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">
            </select>

            <select data-placeholder="فیلتر محصولات"
                    name="product_id" class="select2-standard"
                    data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
            </select>

            <select name="dispatcher_duration" class="select2"
                    data-placeholder="بازه زمانی توزیع"
                    data-minimum-results-for-search="Infinity">
                <option value="">بازه زمانی توزیع</option>
                <option value="1">توزیع هر ا ساعت</option>
                <option value="3">توزیع هر ۳ ساعت</option>
                <option value="12">توزیع هر ۱۲ ساعت</option>
                <option value="24">توزیع هر ا روز</option>
                <option value="48">توزیع هر ۲ روز</option>
                <option value="72">توزیع هر ۳ روز</option>
                <option value="120">توزیع هر ۵ روز</option>
                <option value="168">توزیع هر ۷ روز</option>
                <option value="720">توزیع هر ۳۰ روز</option>
            </select>

        </div>

        <div class="footer justify-content-between">
            <label>
                <input type="checkbox" name="verify" required>
                تایید ایجاد تسک دسته جمعی
            </label>
            <button class="btn-primary sm" type="submit">ارسال</button>
        </div>

    </form>
</div>
