<div class="card h-100 gap-0">
    <div class="header py-3">
        <i class="icon si-comment-text-r"></i>
        <span class="title">ارسال پیام</span>
        <button class="btn-primary sm me-auto" onclick="toggleClass(this, '.message-form', 'd-none')">ارسال پیام</button>
    </div>
    @relativeInclude('_form')
    <div class="p-0 pt-4 gap-0">
        @for($i=1;$i<=4;$i++)
            @relativeInclude('_message-item')
        @endfor
    </div>
</div>
