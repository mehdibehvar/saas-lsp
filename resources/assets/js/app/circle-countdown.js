export  function circleCountDown() {
    $(".countdown-circle").each(function () {
        if (!$(this).hasClass('d-none')) {
            let element = $(this);
            let countdownNumberEl = $(this).find('.number');
            let time = $(this).data('time');
            let icon = $(this).data('icon');
            let countdown = time;
            countdownNumberEl.text(countdown);
            let timer = setInterval(function () {
                if (countdown > 1 && !element.hasClass('finished')) {
                    countdown = --countdown <= 0 ? time : countdown;
                    countdownNumberEl.text(countdown);
                } else {
                    element.css('--time', '0').addClass('finished');
                    countdownNumberEl.text('').addClass('icon').addClass(icon);
                    clearInterval(timer);
                    if (typeof window[element.data('finished-fn')] == "function") {
                        window[element.data('finished-fn')].call();
                    }
                }
            }, 1000);
        }
    });
}
