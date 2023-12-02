$(function () {
    $(document).on('change', '.channels input[type=checkbox]', function () {
        let _this = $(this);

        if (this.checked == true) {
            $('.' + _this.val()).removeClass('d-none');
        } else {
            $('.' + _this.val()).addClass('d-none');
        }
    });
})