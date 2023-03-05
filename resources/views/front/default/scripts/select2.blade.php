<link  href="<?=ASSETS_URL()?>js/plugins/select2/select2.min.css"  rel="stylesheet"/>
<script src="<?=ASSETS_URL()?>js/plugins/select2/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('.select-js').select2({});
        $('.select-js-lg').select2().data('select2').$container.addClass("select-js-lg");
        $('.select-js-sm').select2().data('select2').$container.addClass("select-js-sm");
    });
</script>