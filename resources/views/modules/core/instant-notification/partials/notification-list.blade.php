<section class="mt-5">
    <div class="header">
        <h4>لیست ارسال های دسته جمعی</h4>
    </div>
    <div class="content">
        <div class="list-row head">
            <div class="content align-items-center">
                <div class="scrollable">
                    <div class="list-col">عنوان</div>
                </div>
                <div class="list-col sm fs-14">نحوه ارسال</div>
                <div class="list-col sm fs-14 text-success">ارسال های موفق</div>
                <div class="list-col sm fs-14 text-danger">ارسال های ناموفق</div>
                <div class="list-col sm fs-14">تاریخ آخرین تلاش</div>
                <div class="d-flex align-items-center">
                    <span class="row-icon btn-circle sm"></span>
                </div>
            </div>
        </div>
        @foreach($notifications as $notification)
            @relativeInclude('notification-item')
        @endforeach
        <div class="row row-fix-m">
            <div class="col-12 pt-4">
                {{ $notifications->appends(request()->all())->links('Component::pagination') }}
            </div>
        </div>
    </div>
</section>
