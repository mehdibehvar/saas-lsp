export const otpInput = $('input[name=otp]');

export const updateOtpInput = function () {
    otpInput.val('');

    $('form input.jump-next-input').each(function (index, elm) {
        if (elm.value) {
            otpInput.val(otpInput.val() + elm.value)
        }
    })
}

export const submitOtpForm = function (form) {
    const submitButton = form.find('button.btn-submit');

    submitButton.trigger('click');

    submitButton.prop('disabled', true);

    setTimeout(function () {
        submitButton.prop('disabled', false);
    }, 1000);
}