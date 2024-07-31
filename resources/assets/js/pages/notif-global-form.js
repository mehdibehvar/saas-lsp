import { initCkeditorMini } from "../plugins/ckeditor/ckeditor";
import select2 from "select2";

const updateInputChannel = (elm) => {
    if (null === elm) {
        return;
    }

    let _this = $(elm),
        parent = $('.channels-notifications');
    if (elm.checked === true) {
        parent.find('.' + _this.val()).removeClass('d-none');
    } else {
        parent.find('.' + _this.val()).addClass('d-none');
    }
};

const updateNotificationContent = (data) => {
    $('#notificationConditionForm').html(data.response.html);
    $('.select2').select2();
    initCkeditorMini();
};

$(function () {
    document.querySelectorAll('.channels input[type=checkbox]:checked')
        .forEach(elm => updateInputChannel(elm));
    $(document).on('change', '.channels input[type=checkbox]', function () {
        updateInputChannel(this);
    });
});

window.updateNotificationContent = updateNotificationContent;
