$(document).ready(function ($) {
    let videoRatingEmoji = $('.video-rating .rates > *');
    let videoRatingTextarea = $('.video-rating textarea');
    let videoRatingButton = $('.video-rating .btn-submit');
    videoRatingEmoji.click(function (){
        videoRatingTextarea.attr("placeholder", $(this).data('placeholder'));
        videoRatingTextarea.removeClass('d-none')
        videoRatingButton.removeClass('d-none')
    })
})
