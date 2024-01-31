const updateInputChannel = (elm) => {
    if (null === elm) {
        return;
    }

    let _this = $(elm);
    if (elm.checked == true) {
        $('.' + _this.val()).removeClass('d-none');
    } else {
        $('.' + _this.val()).addClass('d-none');
    }
};

$(function () {
    updateInputChannel(document.querySelector('.channels input[type=checkbox]:checked'))
    $(document).on('change', '.channels input[type=checkbox]', function () {
        updateInputChannel(this);
    });
})
