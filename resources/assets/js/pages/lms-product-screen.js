import { circleCountDownUtils } from '../app/circle-countdown';
export const initLmsProductScreen = () => {
  let videoScreenVideo = $('.video-screen video');
  if (videoScreenVideo.length === 0) {
    return;
  }
  videoFeedback();
  function videoFeedback() {
    let videoScreenSideOverlay = $('.video-screen .side-overlay');
    let videoScreenTitle = $('.video-screen .side-overlay .side-title');
    let videoScreenSubtitle = $('.video-screen .side-overlay .side-subtitle');
    let videoScreenListItem = $(
      '.video-screen .side-overlay .video-list .list-item',
    );
    let videoScreenNextItem = $('.video-screen .side-overlay .next-item');
    let videoScreenCircleCountDown = $(
      '.video-screen .side-overlay .countdown-circle',
    );
    let showVideoScreenSideOverlay = $('.show-video-screen-side-overlay');
    videoScreenVideo.on({
      timeupdate: function (e) {
        if (this.duration - this.currentTime <= 20) {
          if (!videoScreenSideOverlay.hasClass('show')) {
            videoScreenSideOverlay.addClass('show');
            videoScreenCircleCountDown.removeClass('d-none');
            circleCountDownUtils(
              '.countdown-circle',
              this.duration - this.currentTime,
              videoFeedbackNextItem,
            );
          }
        }
        if (this.duration - this.currentTime === 0) {
          videoFeedbackNextItem();
          videoScreenCircleCountDown.addClass('finished');
        }
      },
    });
    videoScreenListItem.click(function () {
      videoScreenListItem.removeClass('select');
      $(this).addClass('select');
      videoScreenListItem.addClass('d-none');
      $(this).find('.icon').css('filter');
      videoScreenSideOverlay.css('background', $(this).data('color'));
      videoScreenSideOverlay.append('<div class="spinner"></div>');
      videoScreenTitle.text('در حال ذخیره سازی');
      videoScreenSubtitle.css('opacity', '0');
    });
    showVideoScreenSideOverlay.click(function () {
      if (!$(this).hasClass('disable')) {
        videoScreenSideOverlay.addClass('show');
        videoScreenCircleCountDown.removeClass('d-none');
        circleCountDownUtils('.countdown-circle', 20, videoFeedbackNextItem);
        $(this).addClass('disable');
      }
    });
  }
  function videoFeedbackSave(data) {
    let videoScreenSideOverlay = $('.video-screen .side-overlay');
    let videoScreenTitle = $('.video-screen .side-overlay .side-title');
    if (typeof videoScreenSideOverlay.data('redirect') !== 'undefined') {
      window.location.replace(videoScreenSideOverlay.data('redirect'));
      videoScreenTitle.text(videoScreenTitle.data('success-message-redirect'));
    } else {
      videoScreenSideOverlay.find('.spinner').remove();
      videoScreenTitle.text(videoScreenTitle.data('success-message'));
      window.setTimeout(function () {
        videoScreenSideOverlay.removeClass('show');
      }, 1000);
    }
  }
  function videoFeedbackNextItem() {
    let videoScreenNextItem = $('.video-screen .side-overlay .next-item');
    videoScreenNextItem
      .attr('href', videoScreenNextItem.data('redirect'))
      .removeClass('disable');
  }
  window.videoFeedback = videoFeedback;
  window.videoFeedbackSave = videoFeedbackSave;
  window.videoFeedbackNextItem = videoFeedbackNextItem;
};
