$(function() {
    //Save Shortcode Signal for Views Statistics
    let HookSignal = $('.hook-signal').data('hook-signal');
    if (typeof HookSignal !== 'undefined'){
        $.ajax({
            url: HookSignal,
            type: 'POST'
        });
    }
})
