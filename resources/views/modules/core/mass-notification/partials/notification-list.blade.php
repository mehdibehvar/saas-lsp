<section class="mt-5">
    <div class="header">
        <h4>لیست ارسال های دسته جمعی</h4>
    </div>
    <div class="content">
        <div class="list-row head">
            <div class="content align-items-center">
                <div class="scrollable py-0">
                    <div class="list-col">عنوان</div>
                </div>
                <div class="list-col sm fs-14">نحوه ارسال</div>
                <div class="list-col sm fs-14">وضعیت</div>
                <div class="list-col sm fs-14">ارسال های موفق</div>
                <div class="list-col sm fs-14">ارسال های ناموفق</div>
                <div class="list-col sm fs-14">تاریخ ارسال</div>
                <div class="d-flex align-items-center">
                    <span class="row-icon btn-circle sm" style="height: 15px !important;"></span>
                </div>
            </div>
        </div>
        @foreach($massNotifications as $massNotification)
            @relativeInclude('notification-item', ['notification' => $massNotification->notification])
        @endforeach
        <div class="row row-fix-m">
            <div class="col-12 pt-4">
                {{ $massNotifications->appends(request()->all())->links('Component::pagination') }}
            </div>
        </div>
    </div>
</section>
