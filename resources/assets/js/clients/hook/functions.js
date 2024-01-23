$(function() {
    $(document).on('click', '.link-redirect', function () {
        window.location.replace($(this).data('redirect'));
    });

    //Save Shortcode Signal for Views Statistics
    let HookSignal = $('.hook-signal').data('hook-signal');
    if (typeof HookSignal !== 'undefined'){
        $.ajax({
            url: HookSignal,
            type: 'POST'
        });
    }
});

$('#section-form').on('DOMSubtreeModified', function(){
    countDown()
});

function countDown(){
    let autoDownload = $('.auto-download')
    if (autoDownload.length && autoDownload.data('time')) {
        autoDownload.each(function() {
            let time = autoDownload.data('time')
            $(this).data('time', null)
            let redirect = autoDownload.data('redirect')
            $(this).data('redirect', null)
            let countdown = autoDownload.data('countdown')
            $(this).data('countdown', null)
            let interval = setInterval(function (){
                if (time !== 0) {
                    $(countdown).text(time+' ثانیه تا دانلود')
                    time--
                }
                else {
                    $(countdown).text('در حال دانلود...')
                    window.location.replace(redirect)
                    clearInterval(interval);
                }
            }, 1000);
        });
    }
}
