<script src="{{ Vite::asset('resources/assets/js/configs/videojs.js') }}" type="module"></script>

<link rel="stylesheet" href="{{ Vite::asset('node_modules/video.js/dist/video-js.css')}}">

<script>
    let player = videojs('video-js', {
        playbackRates: [0.5, 1, 1.25, 1.5, 2, 2.5, 3]
    });
    player.hotkeys({
        volumeStep: 0.1,
        seekStep: 10
    });
</script>
