import { toFaNumber } from "../number-formatters";

export const startDisableTimer = function () {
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
                timerDisplay.text(toFaNumber(currentTime) + "s");
            }
        }, 1000);
    });
};

////this code is for test in uikit 
const testHtml = `<button class="btn bg-primary" data-disable-time="10">
برو به
<i class="timer-display">                       
</i>
<i class="icon si-copy-r"></i>
</button>
<script>
    $(function () {
        window.startDisableTimer()
    })
</script>
`;
const appendButton=$("#appendHtml");
const ajaxhtmlWrapper=$('.ajax-html');
appendButton.on('click',function () {
    ajaxhtmlWrapper.append(testHtml)
})