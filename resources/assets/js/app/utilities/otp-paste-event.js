import { toEnNumber } from "../number-formatters";

toEnNumber
$(function () {
    var verificationForm=$('#verification-form');
    var otpInputs = $('.jump-next-input');
    const otpInputsNum=verificationForm.find('.jump-next-input').length;
    otpInputs.on('paste', function (event) {
        if ($(this).is(':focus')) {
            var pastedData = (event.originalEvent || event).clipboardData.getData('text');
            var otpDigits = toEnNumber(pastedData).replace(/\D/g, '').split('').slice(0,otpInputsNum);
            for (var i = 0; i < otpDigits.length; i++) {
                otpInputs[i].value = otpDigits[i];
            }
            otpInputs[otpDigits.length-1].focus()
            event.preventDefault(); 
        }

    });
});
