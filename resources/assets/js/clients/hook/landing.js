import '../../jquery';
import {count} from "@ckeditor/ckeditor5-utils";

// let stickyTab = $('.sticky-tab');
// let stickyTabLink = stickyTab.find('a');
// let stickyTabOffsetTop = stickyTab.offset().top;
// $(window).scroll(function () {
//
//     if ($(window).scrollTop() > stickyTabOffsetTop) {
//         stickyTab.addClass("fixed");
//
//     } else {
//         stickyTab.removeClass("fixed");
//     }
// });
// stickyTabLink.click(function (){
//     stickyTabLink.removeClass('active')
//     let link = $(this)
//     let linkId = link.attr('href')
//     link.addClass('active')
//     $('html, body').animate({
//         scrollTop: $(linkId).offset().top
//     }, 2000);
// })

$(function() {
    let autoDownload = $('.auto-download')
    if (autoDownload.length) {
        autoDownload.each(function() {
            let time = autoDownload.data('time')
            let redirect = autoDownload.data('redirect')
            let countdown = autoDownload.data('countdown')
            setInterval(function (){
                if (time !== 0) {
                    $(countdown).text(time+' ثانیه تا دانلود')
                    time--
                }
                else {
                    $(countdown).text('در حال دانلود...')
                    window.location.replace(redirect)
                }
            }, 1000);
        });
    }
});
