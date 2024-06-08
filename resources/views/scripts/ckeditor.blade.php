@include('Script::init-ckeditor')
<script src="{{ Vite::asset('resources/assets/js/plugins/ckeditor/ckeditor.js') }}" type="module"></script>
<script type="module">
    initCkeditor();
    initCkeditorMini();
    initCkeditorText();
</script>
<link rel="stylesheet" href="{{ Vite::asset('init-ckeditor.css') }}">
