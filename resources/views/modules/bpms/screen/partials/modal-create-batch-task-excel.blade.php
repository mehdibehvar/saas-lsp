<div class="modal sm" id="create-batch-task-excel">
    <form action="{{ route('bpms.workflow.insert.tasks', $workflow->id) }}"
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
                    data-ajax_url="{{ route('hr.employees.getForSelect', ['key' => 'user_id']) }}">
            </select>

            <select data-placeholder="فیلتر محصولات"
                    name="product_id" class="select2-standard"
                    data-ajax_url="{{ route('getAvailableForPurchase') }}">
            </select>

            <select name="dispatcher_at" class="select2"
                    data-placeholder="بازه زمانی توزیع"
                    data-minimum-results-for-search="Infinity">
                <option value="">بازه زمانی توزیع</option>
                <option value="{{ verta()->addHour()->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ا ساعت آینده</option>
                <option value="{{ verta()->addHours(3)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۳ ساعت آینده</option>
                <option value="{{ verta()->addHours(12)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۱۲ ساعت آینده</option>
                <option value="{{ verta()->addDay()->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ا روز آینده</option>
                <option value="{{ verta()->addDays(2)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۲ روز آینده</option>
                <option value="{{ verta()->addDays(3)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۳ روز آینده</option>
                <option value="{{ verta()->addDays(5)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۵ روز آینده</option>
                <option value="{{ verta()->addDays(7)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۷ روز آینده</option>
                <option value="{{ verta()->addDays(30)->toCarbon()->format('Y-m-d H:i:s') }}">توزیع در ۳۰ روز آینده</option>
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
