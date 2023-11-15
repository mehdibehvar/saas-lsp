{{-- <link  href="{{ Vite::asset('resources/assets/js/plugins/highlight/highlight.css')}}"  rel="stylesheet"/> --}}
<script src="{{ Vite::asset('resources/assets/js/configs/highlightConfig.js')}}"></script>

<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        document.querySelectorAll('pre').forEach((el) => {
            hljs.highlightElement(el);
        });
    });
</script>
