<link  href="{{ app_asset_url('js/plugins/select2/css/select2.min.css') }}"  rel="stylesheet"/>
<script src="{{ app_asset_url('js/plugins/select2/js/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2();
        // $('.select2-lg').select2().data('select2').$container.addClass("select-js-lg");
        // $('.select2-sm').select2().data('select2').$container.addClass("select-js-sm");
    });
</script>
