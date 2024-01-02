export function circleCountDown() {
    $(".countdown-circle").each(function () {
        if (!$(this).hasClass('d-none')) {
            circleCountDownUtils(this, $(this).data('time'))
        }
    });
}

export function circleCountDownUtils(selector,jsTime, endFn){
    let element = $(selector)
    let countdownNumberEl = element.find('.number')
    let time = parseInt(jsTime)
    let icon = element.data('icon')
    let countdown = time
    countdownNumberEl.text(countdown)
    element.css('--time', time+'s')
    let timer = setInterval(function () {
        if (countdown > 0 && !element.hasClass('finished')) {
            countdown = --countdown <= 0 ? 0 : countdown
            countdownNumberEl.text(countdown)
        } else {
            element.css('--time', '0').addClass('finished');
            countdownNumberEl.text('').addClass('icon').addClass(icon)
            clearInterval(timer);
            if (typeof window[element.data('finished-fn')] == "function") {
                window[element.data('finished-fn')].call()
            }
            if (endFn){
                endFn();
            }
        }
    }, 1000)
}
