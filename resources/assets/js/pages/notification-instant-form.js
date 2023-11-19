$(document).ready(function () {
    $('.select-type').change(function () {
        $(this).closest('.row').find('.select2').prop('disabled', true);
        $(this).closest('div').find('.select2').prop('disabled', false);
    });
});
