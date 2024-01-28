export const startTimer = function () {
    const timerButtons = $("[data-disable-time]");

    timerButtons.each(function () {
        const button = $(this);
        const timerDisplay = button.find(".timer-display");
        const icon = button.find(".icon");
        const time = button.data("disable-time");
        let currentTime = time;
        button.prop("disabled", true);
        icon.hide();
        const countdownInterval = setInterval(() => {
            currentTime--;

            if (currentTime <= 0) {
                clearInterval(countdownInterval);
                timerDisplay.text("");
                button.prop("disabled", false);
                icon.show();
            } else {
                timerDisplay.text(currentTime + "s");
            }
        }, 1000);
    });
};
window.startTimer = startTimer;
