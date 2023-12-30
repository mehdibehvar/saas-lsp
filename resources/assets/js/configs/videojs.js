import videojs from "video.js";
import "videojs-hotkeys";
let videojsSelector = document.querySelector('.video-js')
export let player = videojs(videojsSelector, {
    playbackRates: [0.5, 1, 1.25, 1.5, 2, 2.5, 3]
});
player.aspectRatio('16:9');
player.hotkeys({
    volumeStep: 0.1,
    seekStep: 10
});
