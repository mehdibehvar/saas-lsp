const updateSelectType = (_this) => {
    _this.parent().parent().find('select,.input')
        .prop('disabled', true).val(null)
        .trigger('change');

    _this.parent().find('select,.input')
        .prop('disabled', false).val(null)
        .trigger('change');
}

const updateToPrimaryMode = (data) => {
    let _this = data.tag,
        form = _this.closest('form');

    $('#test-submit').removeClass('spinner-left');
    form
        .attr('action', _this.data('primary_action'))
        .attr('data-after-success', 'refresh')
        .removeAttr('data-fn');
};

$(function () {
    updateSelectType($('.select-type:checked'))
    $(document).on('change', '.select-type', function () {
        updateSelectType($(this));
    });

    $(document).on('click', '#test-submit', function () {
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
