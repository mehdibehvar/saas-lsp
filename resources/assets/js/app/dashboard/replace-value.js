$(function() {
    $(document).on('click', '[data-jsc=replace-value]', function (e) {
        e.stopPropagation();
        e.preventDefault();
        try {
            let _this = $(this),
                target = $(_this.attr('data-target')),
                value = _this.attr('data-value');

            target.val(value);
        } catch (e) {
            console.log(e)
        }
    })
})
