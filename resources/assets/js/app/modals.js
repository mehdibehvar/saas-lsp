import { Utils } from './utils';

$(function() {
    // Modal
    $(document).on('click', '[data-jsc^=modal]', function (e) {
        e.preventDefault();
        e.stopPropagation();
        let _this = $(this),
            modal = $("." + _this.data("jsc")),
            data = _this.data('modal');

        Utils.closeAllModals();
        modal.fadeIn(200).css('display', 'flex');

        if (data && data.action !== undefined) {
            modal.attr('action', data.action);
        }
        if (data && data.header !== undefined) {
            modal.find('.content-header').html(data.header);
        }
        if (data && data.backurl !== undefined) {
            modal.find('input[name=backurl]').val(data.backurl);
        }
        if (data && data.message !== undefined) {
            modal.find('.content').html(data.message);
        }
        if (data && data.btn !== undefined) {
            modal.find('button').html(data.btn);
        }
        if (data && data.method !== undefined) {
            modal.find('input[name=_method]').val(data.method);
        }
    });

    $(document).on('open-modal', '.modal', function (e) {
        Utils.closeAllModals();
        $(this).css('display', 'flex');
    });

    $(document).on('click', '.modal .close', function () {
        Utils.closeAllModals();
    });

    $(document).on('keydown', function (e) {
        if (e.key === "Escape") {
            // close in press Escape
            Utils.closeAllModals();
        }
    });
});
