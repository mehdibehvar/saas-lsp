<div class="tab-content received-sms active">
    <div class="card h-100 gap-0 p-0">
        <div class="header d-block py-3">
            <div class="row">
                <div class="col-xxl-9 col-xl-8 col-lg-7 col-md-8 d-flex align-items-center gap-2">
                    <span>پیام های ارسالی کاربر</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-5 col-md-4 d-flex justify-content-end">
                    <span>{{ count($data->result) }} پیامک دریافتی</span>
                </div>
            </div>
        </div>
        <div class="p-0 gap-0 all-sms">
            <div class="list-row-simple m-0 py-4 mb-4">
                @if(count($data->result) > 0)
                    <div class="list-row grid">
                        <div class="content">
                            <div class="list-col">متن پیامک</div>
                            <div class="list-col me-auto text-start ltr">تاریخ</div>
                        </div>
                    </div>
                    @foreach($data->result as $receivedSms)
                        @relativeInclude('_item')
                    @endforeach
                @else
                    <p>این کاربر با شماره تماس {{ request()->get('search') }} تا کنون پیامکی ارسال نکرده است.</p>
                @endif
            </div>
        </div>

    </div>
</div>
