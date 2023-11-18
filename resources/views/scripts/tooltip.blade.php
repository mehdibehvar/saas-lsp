<link  href="{{ Vite::asset('resources/assets/js/plugins/tooltip/tooltip.css') }}"  rel="stylesheet"/>
<script src="{{ Vite::asset('resources/assets/js/plugins/tooltip/tooltip.js') }}" type="module"></script>

<script type="module">
$(document).ready(function(){
    $('[title]').tipTop();
});
</script>
