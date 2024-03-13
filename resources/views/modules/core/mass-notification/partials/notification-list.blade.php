<section>
    <div class="header">
        <h4>لیست ارسال های دسته جمعی</h4>
    </div>
    <div class="content">
        <div class="list-row head">
            <div class="content align-items-center">
                <div class="scrollable">
                    <div class="list-col">
                        <small class="subtitle">عنوان</small>
                    </div>
                    <div class="list-col sm text-center align-items-center">
                        <small class="subtitle">درصد</small>
                    </div>
                    <div class="list-col sm text-center align-items-center">
                        <small class="subtitle">نحوه ارسال</small>
                    </div>
                    <div class="list-col sm text-center align-items-center">
                        <small class="subtitle">وضعیت</small>
                    </div>
                    <div class="list-col sm text-center align-items-center">
                        <small class="subtitle">ارسال های موفق</small>
                    </div>
                    <div class="list-col sm text-center align-items-center">
                        <small class="subtitle">ارسال های ناموفق</small>
                    </div>
                    <div class="list-col sm text-center align-items-center">
                        <small class="subtitle">تاریخ ارسال</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="row-icon btn-circle sm" style="height: 15px !important;"></span>
                    </div>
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
