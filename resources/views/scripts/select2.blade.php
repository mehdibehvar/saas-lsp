<link  href="{{ asset('js/plugins/select2/css/select2.css') }}"  rel="stylesheet"/>
<style>
    .input .select2-container,
    .input-group .select2-container {
        padding: 0;
    }

    .input .select2-selection,
    .input-group .select2-selection {
        border: 0;
    }

    .input .select2-container .select2-selection--single,
    .input-group .select2-container .select2-selection--single {
        height: 44px;
    }
</style>
<script src="{{ asset('js/plugins/select2/js/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: 'انتخاب کنید'
        });
        // $('.select2-lg').select2().data('select2').$container.addClass("select-js-lg");
        // $('.select2-sm').select2().data('select2').$container.addClass("select-js-sm");
    });
</script>
