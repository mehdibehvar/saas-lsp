let slplayer = $('#slplayer')
if (slplayer.length){
    let slplayerWidth = slplayer.width() * .5625
    slplayer.find('iframe').css('height',slplayerWidth+'px')
}
