$(function () {
    var otpInputs = $('.jump-next-input');

    otpInputs.on('paste', function (event) {
        if ($(this).is(':focus')) {
            var pastedData = (event.originalEvent || event).clipboardData.getData('text');
            var otpDigits = pastedData.replace(/\D/g, '').split('').slice(0, 6);
    
            for (var i = 0; i < otpDigits.length; i++) {
                otpInputs[i].value = otpDigits[i];
            }
    
            event.preventDefault(); 
        }

    });
});
