$(function() {
    $('.datepicker, .datepicker-start, .datepicker-end, .datepicker-middle, .datepicker-fa')
        .each(function () {
            $(this).attr('autocomplete', 'off')
        });
});