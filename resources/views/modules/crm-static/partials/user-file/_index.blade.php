<div class="card h-100 gap-0">
    <div class="header py-3">
        <i class="icon si-clipboard-text-r"></i>
        <span class="title">پرونده کاربر</span>
        <button class="btn-primary sm me-auto" onclick="toggleClass(this, '.user-file-form', 'd-none')">ثبت پیگیری</button>
    </div>
    @relativeInclude('_form')
    <div class="ps-0 py-4 gap-0">
        @for($i=1;$i<=4;$i++)
            @relativeInclude('_user-file-item')
        @endfor
    </div>
</div>
