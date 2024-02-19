import {select2Standard, select2Template} from "../configs/select2-config";
import {initCkeditorMini} from "../plugins/ckeditor/ckeditor";

const updateSelectType = (_this, mode = 'normal') => {
    let all = _this.parent().parent().find('select,.input'),
        target = _this.parent().find('select,.input')

    all.prop('disabled', true);
    if (mode === 'normal') {
        all.val(null);
    }
    all.trigger('change');

    target.prop('disabled', false);
    if (mode === 'normal') {
        target.val(null);
    }
    target.trigger('change');
}

const updateToPrimaryMode = (data) => {
    let _this = data.tag,
        testSubmit = _this.find('.test-submit');

    testSubmit.removeClass('spinner-left');
    _this
        .attr('action', testSubmit.data('primary_action'))
        .attr('data-after-success', 'refresh')
        .removeAttr('data-fn');
};

const showMassEditForm = (data) => {
    let tag = data.tag,
        target = tag.data('target');

    $(target).html(data.response.html);
    $(target).trigger('change');
    select2Standard();
    select2Template();
    initCkeditorMini();
    $(target).toggleClass('d-block');
};

$(function () {
    updateSelectType($('.select-type:checked'), 'init')
    $(document).on('change', '.select-type', function () {
        updateSelectType($(this));
    });

    $(document).on('click', '.test-submit', function () {
        let _this = $(this),
            form = _this.closest('form');
        _this.addClass('spinner-left');

        form
            .attr('action', _this.data('action'))
            .attr('data-after-success', 'closure')
            .attr('data-fn', 'updateToPrimaryMode')
            .find('button[type=submit]')
            .trigger('click')
        ;
    });
});

window.updateToPrimaryMode = updateToPrimaryMode;
window.showMassEditForm = showMassEditForm;
