$(function () {
    const timerButtons = $('[data-disable-time]');

    timerButtons.each(function () {
        const button = $(this);
        button.prop('disabled', true);

        const timerDisplay = button.find(".timer-display");
        const time = button.data('disable-time');
        let currentTime = time;

        const countdownInterval = setInterval(() => {
            currentTime--;

            if (currentTime <= 0) {
                clearInterval(countdownInterval);
                timerDisplay.text('');
                button.prop('disabled', false); 
            } else {
                timerDisplay.text(currentTime + "s");
            }

        }, 1000);
    });
});
