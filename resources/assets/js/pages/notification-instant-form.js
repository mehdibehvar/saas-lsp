const updateSelectType = (_this) => {
    _this.parent().parent().find('select').prop('disabled', true);
    _this.parent().find('select').prop('disabled', false);
}

$(function () {
    updateSelectType($('.select-type:checked'))
    $(document).on('change', '.select-type', function () {
        let _this = $(this);

        updateSelectType(_this);
    });
});
