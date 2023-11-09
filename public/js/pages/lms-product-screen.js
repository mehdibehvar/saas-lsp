function topicsAjaxLoad(data) {
    let _this = data.tag,
        responseData = data.response,
        target = _this.closest('body').find("#tab-content-topics-section-topics");
    target.append(responseData.html);
    if (responseData.loadMoreUrl){
        $('.load-more').attr('data-ajax','{"route": "'+responseData.loadMoreUrl+'"}')
    }else{
        $('.load-more').addClass('d-none')
    }
}
let tabCol = $('#tab-col');
let sidebarToggle = $('#sidebarToggle');
let contentCol = $('#content-col');
let sidebarCol = $('#sidebar-col');
let videoScreen = $('.video-screen');
sidebarToggle.click(function (){
    $('html, body').animate({scrollTop: $(".video-screen").offset().top - $("#tab-col").height()}, 300);
    if(sidebarToggle.hasClass('toggle')){
        $(this).attr('data-tooltip','بستن سایدبار جلسات')
    }
    else{
        $(this).attr('data-tooltip','نمایش سایدبار جلسات')
    }
    videoScreen.toggleClass('mx-0')
    tabCol.toggleClass('col-xxxl-9 col-xl-8-5 col-lg-8')
    sidebarToggle.toggleClass('ms-sm-neg ms-xxs-neg--xxxl pe-xs ps-lg ps-sm--xxxl ps-lg--xl ps-xs--lg px-xs toggle')
    sidebarToggle.find('i').toggleClass('si-chevrons-right-r')
    contentCol.toggleClass('col-xxxl-8-5 col-xl-8 col-lg-7 col-12')
    sidebarCol.toggleClass('d-none')
    $('.user-feedback-col').toggleClass('col-xl-2 col-lg-3 col-xxxl-3 col-lg-4')
});
function LoadContent(data) {
    let _this = data.tag,
        responseData = data.response,
        target = _this.data('target');
    $(target).replaceWith(responseData.html)
    if($('#sidebarToggle').hasClass('toggle')){
        $('.user-feedback-col').toggleClass('col-xl-2 col-lg-3 col-xxxl-3 col-lg-4')
    }
}
function loadingContent(data) {
    let _this = data.tag,
        target = _this.data('target');
    $(_this).removeAttr('data-jsc')
    $(target).append('<div class="loading-overlay py-xxl">' +
        '<div class="spinner"></div>' +
        '</div>')
}
function loadModalChapters(data) {
    let _this = data.tag,
        responseData = data.response,
        target = _this.data('target');
    $(target).replaceWith(responseData.html)
}
function loadingModalChapters(data) {
    let _this = data.tag,
        target = _this.data('target'),
        modal = _this.data('modal');
    $(modal).css('display','flex')
    $(_this).attr('data-jsc','modal'+modal)
    $(target).append('<div class="loading-overlay position-relative py-lg w-100">' +
        '<div class="spinner"></div>' +
        '</div>')
}
$('.topic-form-toggle').click(function (){
    $(this).toggleClass('gray');
    $('.form').toggleClass('d-none');
    $('.open-form').toggleClass('d-none');
    $('.close-form').toggleClass('d-none')
})

$(document).ready(function ($) {
    videoFeedback()
})
function videoFeedback(){

    let videoScreen = $('.video-screen')
    let videoScreenVideo = $('.video-screen video')
    let videoScreenSideOverlay = $('.video-screen .side-overlay')
    let videoScreenTitle = $('.video-screen .side-overlay .side-title')
    let videoScreenSubtitle = $('.video-screen .side-overlay .side-subtitle')
    let videoScreenListItem = $('.video-screen .side-overlay .video-list .list-item')
    let videoScreenNextItem = $('.video-screen .side-overlay .next-item')
    let videoScreenCircleCountDown = $('.video-screen .side-overlay .countdown-circle');
    let showVideoScreenSideOverlay = $('.show-video-screen-side-overlay');
    videoScreenVideo.on({
        timeupdate: function(e) {
            if (this.duration - this.currentTime <= 20){
                if(!videoScreenSideOverlay.hasClass('show')){
                    videoScreenSideOverlay.addClass('show')
                    videoScreenCircleCountDown.removeClass('d-none')
                    circleCountDown();
                }
            }
        }
    });
    videoScreenListItem.click(function (){
        videoScreenListItem.removeClass('select')
        $(this).addClass('select')
        videoScreenListItem.addClass('d-none')
        $(this).find('.icon').css('filter')
        videoScreenSideOverlay.css('background', $(this).data('color'))
        videoScreenSideOverlay.append('<div class="spinner"></div>')
        videoScreenTitle.text('در حال ذخیره سازی')
        videoScreenSubtitle.css('opacity', '0')
    })
    showVideoScreenSideOverlay.click(function (){
        if(!$(this).hasClass('disable')){
            videoScreenSideOverlay.addClass('show')
            videoScreenCircleCountDown.removeClass('d-none')
            circleCountDown();
            $(this).addClass('disable')
        }
    })
    player.on('ended', function() {
        videoFeedbackNextItem()
        videoScreenCircleCountDown.addClass('finished')
    });
}
function videoFeedbackSave(data) {
    let videoScreenSideOverlay = $('.video-screen .side-overlay')
    let videoScreenTitle = $('.video-screen .side-overlay .side-title')
    if (typeof videoScreenSideOverlay.data('redirect') !== 'undefined') {
        window.location.replace(videoScreenSideOverlay.data('redirect'))
        videoScreenTitle.text('مرسی '+videoScreenTitle.data('user')+' عزیز، در حال انتقال به جلسه بعدی')
    }
    else{
        videoScreenSideOverlay.find('.spinner').remove()
        videoScreenTitle.text('مرسی '+videoScreenTitle.data('user')+' عزیز، دیدگاهت با موفقیت ذخیره شد')
        window.setTimeout(function (){
            videoScreenSideOverlay.removeClass('show')
        },1000)
    }
}
function videoFeedbackNextItem(){
    let videoScreenNextItem = $('.video-screen .side-overlay .next-item')
    videoScreenNextItem.attr('href', videoScreenNextItem.data('redirect')).removeClass('disable')
}
