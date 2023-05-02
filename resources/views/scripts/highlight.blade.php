<link  href="<?=asset('js/plugins/highlight/highlight.css')?>"  rel="stylesheet"/>
<script src="<?=asset('js/plugins/highlight/highlight.min.js')?>"></script>

<script>
    document.addEventListener('DOMContentLoaded', (event) => {
        document.querySelectorAll('pre').forEach((el) => {
            hljs.highlightElement(el);
        });
    });
</script>
