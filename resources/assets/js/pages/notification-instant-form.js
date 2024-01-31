const updateSelectType = (_this) => {
    _this.parent().parent().find('select,.input').prop('disabled', true).val(null).trigger('change');
    _this.parent().find('select,.input').prop('disabled', false).val(null).trigger('change');
}

$(function () {
    updateSelectType($('.select-type:checked'))
    $(document).on('change', '.select-type', function () {
        updateSelectType($(this));
    });
});
