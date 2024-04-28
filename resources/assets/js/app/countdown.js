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

////banner promotion js logic
const countDownTimer = $(".countdown");
function countDown() {
    countDownTimer.each(function () {
        let countDown = Date.parse($(this).data("date"));
        let counter = setInterval(() => {
            let dateNow = new Date().getTime();
            let dateDifferent = countDown - dateNow;

            if (dateDifferent < 0) dateDifferent = 0;

            let days = Math.floor(dateDifferent / (1000 * 60 * 60 * 24));
            let hours = Math.floor(
                (dateDifferent % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
            );
            let minutes = Math.floor(
                (dateDifferent % (1000 * 60 * 60)) / (1000 * 60)
            );
            let seconds = Math.floor((dateDifferent % (1000 * 60)) / 1000);

            let daysSelector = $(this).find(".days");
            let hoursSelector = $(this).find(".hours");
            let minutesSelector = $(this).find(".minutes");
            let secondsSelector = $(this).find(".seconds");

            daysSelector.html(days);
            hoursSelector.html(hours);
            minutesSelector.html(minutes);
            secondsSelector.html(seconds);

            if (days <= 0) {
                daysSelector.parent().css("display", "none");
            }

            if (dateDifferent <= 1000) {
                clearInterval(counter);
            }
        }, 1000);
    });
}
if (countDownTimer) {
    countDown();
}
