const updateSelectType = (_this) => {
    _this.parent().parent().find('select').prop('disabled', true);
    _this.parent().find('select').prop('disabled', false);
}

const updateProductType = (_this) => {
    let wrapper = _this.parent().parent().parent().find('.wrapper'),
        currentType = $('.select-type:checked').val(),
        target = _this.val()

    if (currentType !== 'entities') {
        return;
    }
    wrapper.find('.input-group').addClass('d-none');
    wrapper.find('.input-group select').prop('disabled', true);

    wrapper.find('.' + target).removeClass('d-none');
    wrapper.find('.' + target + ' select').prop('disabled', false);
};

$(function () {
    updateSelectType($('.select-type:checked'))
    $(document).on('change', '.select-type', function () {
        let _this = $(this);

        updateSelectType(_this);
    });

    updateProductType($('select[name=entity_type]'));
    $(document).on('change', 'select[name=entity_type]', function () {
        let _this = $(this);

        updateProductType(_this);
    });
});
