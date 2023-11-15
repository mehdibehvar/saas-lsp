$(function () {
    let videoRating = $('.video-rating');
    let videoRatingEmoji = $('.video-rating .rates > *');
    let videoRatingTextarea = $('.video-rating textarea');
    let videoRatingSubmitBtn = $('.video-rating .btn-submit');
    let videoRatingCloseBtn = $('.video-rating .close');
    videoRatingEmoji.on('click',function (){
        videoRatingTextarea.attr("placeholder", $(this).data('placeholder'));
        videoRatingTextarea.removeClass('d-none')
        videoRatingSubmitBtn.removeClass('d-none')
    });
    videoRatingCloseBtn.on('click',function (){
        videoRating.removeClass('show')
    });
})

