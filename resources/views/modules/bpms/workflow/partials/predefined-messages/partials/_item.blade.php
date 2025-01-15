<div class="list-row sm grid">
    <div class="content">
        <div class="scrollable">
            <i class="icon si-comment-text-r"></i>
            <div class="list-col lg">
                <span class="title">{{ $predefinedMessage['title'] }}</span>
            </div>
            <div class="list-col sm flex-row">
                @if(in_array('sms', $predefinedMessage['channels']))
                    <i class="badge-secondary-light sm rounded fs-15 si-comment-text" data-tooltip="پیامک"></i>
                @elseif(in_array('email', $predefinedMessage['channels']))
                    <i class="badge-secondary-light sm rounded fs-15 si-email" data-tooltip="ایمیل"></i>
                @elseif(in_array('whatsapp', $predefinedMessage['channels']))
                    <i class="badge-secondary-light sm rounded fs-15 si-whatsapp" data-tooltip="واتساپ"></i>
                @elseif(in_array('telegram', $predefinedMessage['channels']))
                    <i class="badge-secondary-light sm rounded fs-15 si-telegram" data-tooltip="تلگرام"></i>
                @elseif(in_array('inapp', $predefinedMessage['channels']))
                    <i class="badge-secondary-light sm rounded fs-15 si-app" data-tooltip="درون برنامه‌ای"></i>
                @endif
            </div>
        </div>
        <button class="row-icon btn-circle sm si-edit-3" data-jsc="footer.edit"></button>
        <a href="" class="row-icon btn-circle sm si-trash-2" data-jsc="modal#action-modal" data-method="DELETE"
           data-modal='{"action":"{{ safe_route('core.notify.api.admin.v3.predefined-message.delete', $predefinedMessage['id']) }}","backurl":"#","header":"حذف پیام آماده","message":"آیا قصد دارید این پیام آماده را حذف کنید؟","btn":"حذف","method":"delete"}'></a>
    </div>
    <div class="footer edit">
        <div class="card-inline mt-2">
            @relativeInclude('_form')
        </div>
    </div>
</div>
