$(document).ready(function ($) {
    let videoRating = $('.video-rating');
    let videoRatingEmoji = $('.video-rating .rates > *');
    let videoRatingTextarea = $('.video-rating textarea');
    let videoRatingSubmitBtn = $('.video-rating .btn-submit');
    let videoRatingCloseBtn = $('.video-rating .close');
    videoRatingEmoji.click(function (){
        videoRatingTextarea.attr("placeholder", $(this).data('placeholder'));
        videoRatingTextarea.removeClass('d-none')
        videoRatingSubmitBtn.removeClass('d-none')
    });
    videoRatingCloseBtn.click(function (){
        videoRating.removeClass('show')
    });

    $('.sticky-action .action-btn').click(function (){
        $(this.parentNode).toggleClass('show');
    });
    $('body').on('click',function(event) {
        if (!$(event.target).is('.sticky-action,.sticky-action *,.pdp-default,.pdp-default *,.yearSelect,.yearSelect *,.monthSelect,.monthSelect *,.pdp-header, .pdp-header *, .pdp-footer, .pdp-footer *')) {
            $(".sticky-action").removeClass("show");
        }
    });
    $(".js-redirect").click(function(e) {
        e.preventDefault();
        window.location = $(this).data("link");
    });

    $('.filter-btn').click(function (){
        $('.filter-content').toggleClass('d-none')
    })
})
