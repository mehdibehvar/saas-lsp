$(function () {
    $(document).on('change', '.select-type', function () {
        $(this).parent().parent().find('.select2-ajax').prop('disabled', true);
        $(this).parent().find('.select2-ajax').prop('disabled', false);
    });
});
