$(function() {
    $(document).on('click', '[data-jsc=append-value]', function (e) {
        e.stopPropagation();
        e.preventDefault();
        try {
            let _this = $(this),
                target = $(_this.attr('data-target')),
                value = _this.attr('data-append');

            target.val(target.val() + value);
        } catch (e) {
            console.log(e)
        }
    })
})
