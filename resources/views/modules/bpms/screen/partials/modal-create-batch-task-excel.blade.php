<div class="modal sm" id="create-batch-task-excel">
    <div class="card">
        <div class="header">
            ایجاد تسک دسته‌جمعی از فایل اکسل
        </div>
        <div class="align-items-stretch">
            <a href="" class="btn theme outline w-100 mb-4" style="--theme: #1d6f42">
                <img class="icon" src="{{ Vite::asset('resources/assets/img/icons/excel.svg') }}" alt="">
                دریافت فایل نمونه اکسل استاندارد
            </a>
            <label class="btn theme w-100 position-relative" for="file-file" style="--theme: #1d6f42">
                <i class="si-folder-upload"></i>
                انتخاب فایل اکسل
                <input type="file" name="file" id="file-file" class="d-none">
            </label>
            <select multiple data-placeholder="افراد دریافت کننده تسک" name="owners" class="select2-template"
                    data-template="simple-users"
                    data-ajax_url="{{ route('core.user.getForSelect') }}"
                    data-class="" data-dropdown-class="b-0">
            </select>
            <select name="time-period" class="select2" data-placeholder="بازه زمانی توزیع" data-minimum-results-for-search="Infinity">
                <option value="">بازه زمانی توزیع</option>
                <option value="1">توزیع در ا ساعت آینده</option>
                <option value="2">توزیع در ۳ ساعت آینده</option>
                <option value="3">توزیع در ۱۲ ساعت آینده</option>
                <option value="4">توزیع در ا روز آینده</option>
                <option value="5">توزیع در ۲ روز آینده</option>
                <option value="6">توزیع در ۳ روز آینده</option>
                <option value="7">توزیع در ۵ روز آینده</option>
                <option value="8">توزیع در ۷ روز آینده</option>
                <option value="9">توزیع در ۳۰ روز آینده</option>
            </select>
        </div>
        <div class="footer justify-content-between">
            <label>
                <input type="checkbox" name="verify">
                تایید ایجاد تسک دسته جمعی
            </label>
            <button class="btn-primary sm" type="submit">ارسال</button>
        </div>
    </div>
</div>
