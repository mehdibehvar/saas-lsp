<link  href="{{ asset('js/plugins/video-js/style.min.css') }}"  rel="stylesheet"/>
<script src="{{ asset('js/plugins/video-js/js.min.js') }}"></script>
<script src="{{ asset('js/plugins/video-js/hotkeys.min.js') }}"></script>
<script>
    let player = videojs('video-js', {
        playbackRates: [0.5, 1, 1.25, 1.5, 2, 2.5, 3]
    });
    player.hotkeys({
        volumeStep: 0.1,
        seekStep: 10
    });
</script>
