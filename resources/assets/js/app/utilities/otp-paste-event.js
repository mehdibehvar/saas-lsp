document.addEventListener('paste', function (event) {
    var pastedData = event.clipboardData.getData('text');
    
    var otpDigits = pastedData.replace(/\D/g, '').split('').slice(0, 6); 

    var inputFields = $('.jump-next-input');
    for (var i = 0; i < otpDigits.length; i++) {
        inputFields[i].value = otpDigits[i];
    }
});
