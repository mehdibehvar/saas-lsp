export const toEnNumber = function (number) {
    if (number == undefined) {
        return '';
    }
    var str = $.trim(number.toString());
    if (str == "") {
        return "";
    }

    str = str.replace(/۰/g, 0);
    str = str.replace(/۱/g, 1);
    str = str.replace(/۲/g, 2);
    str = str.replace(/۳/g, 3);
    str = str.replace(/۴/g, 4);
    str = str.replace(/۵/g, 5);
    str = str.replace(/۶/g, 6);
    str = str.replace(/۷/g, 7);
    str = str.replace(/۸/g, 8);
    str = str.replace(/۹/g, 9);

    return str;
}

export const toFaNumber = function (number) {
    if (number == undefined) {
        return '';
    }
    let str = $.trim(number.toString());
    if (str == "") {
        return "";
    }

    str = str.replace(/0/g, '۰');
    str = str.replace(/1/g, '۱');
    str = str.replace(/2/g, '۲');
    str = str.replace(/3/g, '۳');
    str = str.replace(/4/g, '۴');
    str = str.replace(/5/g, '۵');
    str = str.replace(/6/g, '۶');
    str = str.replace(/7/g, '۷');
    str = str.replace(/8/g, '۸');
    str = str.replace(/9/g, '۹');

    return str;
}

export const toNumberFormat = function (elm) {
    // Get the value.
    let input = elm.val();
    input = input.replace(/[\D\s\._\-]+/g, "");
    input = input ? parseInt(input, 10) : 'a';

    elm.val(function () {
        return (input === 'a') ? "" : input.toLocaleString('en-US');
    });
}

$(function () {
    "use strict";

    // $('.toPersianDigit').val().toPersianDigit();
    $('.en-number').each(function (index, elm) {
        $(elm).text(toEnNumber($(elm).text()));
    });

    // $('.fa-number').each(function (index, elm) {
    //     $(elm).text(toFaNumber($(elm).text()))
    // });

    let form = $('.exists-number-format'),
        input = form.find('.number-format');

    if (input.length > 0) {
        input.each(function (index, elm) {
            toNumberFormat($(elm))
        });

        input.on('keyup', function (event) {
            // When user select text in the document, also abort.
            let selection = window.getSelection().toString();
            if (selection !== '') {
                return;
            }

            // When the arrow keys are pressed, abort.
            if ($.inArray(event.keyCode, [38, 40, 37, 39]) !== -1) {
                return;
            }

            toNumberFormat($(this), event);
        });

        form.on("submit", function () {

            let input = $(this).find('.number-format'),
                int = input.val().replace(/[^\d.]/g, '');

            input.val(parseInt(int));

        });
    }

    $(document).on('change', '.en-number', function (e) {
        $(this).text(toEnNumber($(this).text()));
    });

    $(document).on('change', '.fa-number', function (e) {
        $(this).text(toFaNumber($(this).text()));
    });

    $(document).on('keyup', '.mobile, input.en-number, input[name=mobile]', function (e) {
        $(this).val(toEnNumber($(this).val()));
    });
    
    $(document).on('change', '.mobile, input.en-number, input[name=mobile]', function (e) {
        $(this).val(toEnNumber($(this).val()));
    });
});