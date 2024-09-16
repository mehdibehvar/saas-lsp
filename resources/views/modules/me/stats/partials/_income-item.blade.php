<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <img src="{{ get_media_url($enrollment->entity->icon_multi_color) }}" alt="">
            <div class="list-col lg">
                <span class="title">{{ $enrollment->entity->title }}</span>
            </div>
            <div class="separator"></div>
            <div class="list-col">
                <small class="subtitle">تاریخ ثبت نام</small>
                <span class="title">
                    {{ $enrollment->created_at_in_persian }}
                </span>
            </div>
            <div class="list-col">
                <small class="subtitle">پرداختی</small>
                <span class="title">
                    {{ $enrollment->pay_amount_in_persian.' تومان' }}
                </span>
            </div>
        </div>
        <a href="" class="row-icon btn-circle sm si-file-download" data-tooltip="دانلود فاکتور"></a>
    </div>
</div>
