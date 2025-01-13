export const initSlplayer = () => {
  const slplayer = $('.slplayer');
  if (slplayer.length === 0) {
    return;
  }
  slplayer.css('display', 'flex');
  if (slplayer.length) {
    let slplayerWidth = slplayer.outerWidth() * 0.5625;
    let slplayerIframe = slplayer.find('iframe');
    slplayerIframe.css('height', slplayerWidth + 'px');
  }
};
