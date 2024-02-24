$(document).ready(function() {
    // Video
    $('.video-wrapper').each(function () {
        var video = $(this).find('video')[0];
        var playBtn = $(this).find('.playVideo');
        var videoOverlay = $(this).find('.video-overlay');
        video.removeAttribute('controls');

        playBtn.on('click', function () {
            if (video.paused) {
                video.play();
                videoOverlay.fadeOut(200);
                video.setAttribute('controls', true);
            } else {
                video.pause();
            }
        });
    });

    // Height of Device
    var deviceHeight = $(window).height();
    $('body').css('height', deviceHeight + 'px');
});
