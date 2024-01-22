import '../../jquery'
import '../../jss'
import './functions'
$(function() {

    let truncateToggle = $('.ls-client-hook-truncate-toggle')
    let truncateBtn = $('.ls-client-hook-toggle-btn')

    if($(truncateToggle).height() > 800){
        // $(truncateToggle).addClass('active')
        $('.ls-client-hook-sticky-bottom').removeClass('ls-client-hook-d-none')
    }

    $(truncateBtn).click(function () {
        $(this).parent().addClass('show')
    });

    //slideIn .fixed-bottom when scroll
    $(window).scroll(function () {
        if($(truncateToggle).height() > 800){
            let fixedBottomScrollSlideIn = $('.ls-client-hook-fixed-bottom.ls-client-hook-scroll-slide-in');
            $(fixedBottomScrollSlideIn).css('--fixed-bottom-scroll-slide-out','-'+ fixedBottomScrollSlideIn.height()+'px')
            if ($(document).scrollTop() >= $(window).height() * .2) {
                fixedBottomScrollSlideIn.addClass('slide-in');
            } else {
                fixedBottomScrollSlideIn.removeClass('slide-in');
            }
            let slideOutTarget = $(fixedBottomScrollSlideIn).data('slide-out');
            if ($(document).scrollTop() >= $(slideOutTarget).position().top - $(window).height()) {
                fixedBottomScrollSlideIn.addClass('slide-out');
            }else{
                fixedBottomScrollSlideIn.removeClass('slide-out');
            }
        }
    });
})
