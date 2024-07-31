$(function () {
    $(document).on('input', '[data-min-max-number]', function(e){
        var min = parseInt($(this).attr('min'));
        var max = parseInt($(this).attr('max'));
        var val = parseInt($(this).val());
        if(val > max)
        {
            $(this).val(max);
        }
        else if(val < min)
        {
            $(this).val(min);
        }
    });

    $(document).on('keydown', '[data-toggle=just_number]', function (e) {
        // Allow: backspace, delete, tab, escape, enter and .
        if ([46, 8, 9, 27, 13, 110, 190].includes(e.keyCode) ||
            // Allow: Ctrl+A, Ctrl+C, Ctrl+X
            (e.keyCode == 65 && e.ctrlKey) || (e.keyCode == 67 && e.ctrlKey) || (e.keyCode == 88 && e.ctrlKey) ||
            // Allow: home, end, left, right
            (e.keyCode >= 35 && e.keyCode <= 39)) {
            return;
        }
        // Ensure that it is a number and stop the keypress
        if (!((e.shiftKey || (e.keyCode < 48 || e.keyCode > 57)) && (e.keyCode < 96 || e.keyCode > 105))) {
            e.preventDefault();
        }
    });
});
