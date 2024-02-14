const updateInputChannel = (elm) => {
    if (null === elm) {
        return;
    }

    let _this = $(elm),
        parent = _this.closest('.messages');
    if (elm.checked == true) {
        parent.find('.' + _this.val()).removeClass('d-none');
    } else {
        parent.find('.' + _this.val()).addClass('d-none');
    }
};

$(function () {
    document.querySelectorAll('.channels input[type=checkbox]:checked')
        .forEach(elm => updateInputChannel(elm))
    $(document).on('change', '.channels input[type=checkbox]', function () {
        updateInputChannel(this);
    });
})
