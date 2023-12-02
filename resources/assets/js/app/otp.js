export const updateOtpInput = function () {
    let otpInput = $('input[name=otp]');
    otpInput.val('');

    $('form input.jump-next-input').each(function (index, elm) {
        if (elm.value) {
            otpInput.val(otpInput.val() + elm.value)
        }
    })
}