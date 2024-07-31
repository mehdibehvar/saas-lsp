import {otpInput, submitOtpForm, updateOtpInput} from './otp';
import {Utils} from "./utils";

const SELECTOR_RELATED_TO = '.related_to';

$(function() {
    $(document).on('keyup', '.jump-next-input', function (e) {
        e.preventDefault();

        let _this = $(this),
            val = _this.val();

        //shift was down when tab was pressed
        if (e.shiftKey && e.keyCode == 9) {
            _this.val('')
            updateOtpInput();
            return;
        }

        // backspace
        if (e.which == 8) {
            let prev = _this.prev('.jump-next-input');
            if (prev.length > 0) {
                prev.focus().val('');
            } else {
                _this.prevUntil('.jump-next-input').prev('.jump-next-input').focus().val('');
            }

            updateOtpInput();
            return;
        }

        if (!$.isNumeric(val)) {
            _this.val('');
            return false;
        }

        let next = $(this).next('.jump-next-input');
        if (next.length > 0) {
            next.focus();
        } else {
            _this.nextUntil('.jump-next-input').next('.jump-next-input').focus();
        }
        updateOtpInput();

        if (otpInput.val().length == 6) {
            submitOtpForm($(this).closest('form'));
        }
    });

    $(document).on('click', '[data-jsc=checked-all]', function (e) {
        let _this = $(this),
            target = _this.parent().parent().parent().find('input[type=checkbox]');

        if (this.checked == true) {
            target.prop('checked', true);
        } else {
            target.prop('checked', false);
        }
        target.trigger('change')
    });

    $('.input input, .input textarea').each(function () {
        let _this = $(this);

        if (_this.val() != '') {
            _this.closest('.input').addClass('not_empty');
        }
    });

    $(document).on('focus', '.input input, .input textarea', function () {
        $(this).closest('.input').addClass('focus');
    });

    $(document).on('focusout', '.input input, .input textarea', function () {
        let _this = $(this);
        _this.closest('.input').removeClass('focus');
        if (_this.val() == '') {
            _this.closest('.input').removeClass('not_empty');
        } else {
            _this.closest('.input').addClass('not_empty');
        }
    });

    $(document).on('change', '[data-jsc=submit-onChange]', function (e) {
        e.preventDefault();
        $(this).trigger('submit')
    });

    $('[name=title],[name=slug],[class^=datepicker],[type=color]').each(function (index, elm) {
        $(elm).attr('autocomplete', 'off');
    });

    Utils.updateSelectRelatedTo($(SELECTOR_RELATED_TO));

    $(document).on('change', SELECTOR_RELATED_TO, function () {
        Utils.updateSelectRelatedTo($(this));
    });
});
