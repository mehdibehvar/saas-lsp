<div class="card h-100">
    <div class="header py-3">
        <i class="icon si-credit-card-r"></i>
        <span class="title">خریدهای کاربر</span>
    </div>
    <div class="p-0 gap-0">
        @for($i=1;$i<=4;$i++)
            @relativeInclude('_enrollment-item')
        @endfor
    </div>
</div>
