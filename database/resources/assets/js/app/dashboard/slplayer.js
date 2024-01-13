let slplayer = $('#slplayer')
slplayer.css('display','flex')
if (slplayer.length){
    let slplayerWidth = slplayer.outerWidth() * .5625
    let slplayerIframe = slplayer.find('iframe')
    slplayerIframe.css('height',slplayerWidth+'px')
}
