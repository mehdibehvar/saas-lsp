$(function() {
    $('[data-jsc=countdown]').each(function (index, elm) {
        let _elm = $(elm);
        setInterval(function () {
            let val = parseInt(_elm.text())

            if (val <= 0) {
                _elm.text(0)
            } else {
                _elm.text(val - 1)
            }
        }, 1000)
    });
});