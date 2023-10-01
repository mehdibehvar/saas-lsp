<div class="sticky-action position-relative mx-3 bottom-end">
    <button class="action-btn btn-circle sm si-filter-2 shadow-none"></button>
    <div class="action-content card">
        <div class="card-info">
            <div class="tab active">
                <span class="title">{{ $title ?? 'فیلتر کردن نمودارها' }}</span>
            </div>
        </div>
        <div>
            <div class="d-flex flex-column gap-1">
                <div class="input-group sm">
                    <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                        <input type="radio" name="{{ $inputName ?? 'order' }}" value="day" checked> روزانه
                    </label>
                    <label class="bg-transparent flex-grow-1 min-w-fit cursor-pointer">
                        <input type="radio" name="{{ $inputName ?? 'order' }}" value="month"> ماهانه
                    </label>
                </div>
                <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ شروع">
                <input type="text" name="" class="datepicker sm ltr text-center" placeholder="تاریخ پایان">
                <button class="btn-primary sm w-100 mt-3">{{ $btnText ?? 'نمایش اطلاعات' }}</button>
            </div>
        </div>
    </div>
</div>
