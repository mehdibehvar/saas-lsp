<link  href="{{ asset('js/plugins/select2/css/select2.css') }}"  rel="stylesheet"/>
<script src="{{ asset('js/plugins/select2/js/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: 'انتخاب کنید'
        });
        $('.select2-sm').select2({
            placeholder: 'انتخاب کنید',
            selectionCssClass: "sm"
        });
        $('.select2-solid').select2({
            placeholder: 'انتخاب کنید',
            selectionCssClass: "border-0"
        });
        $('.select2-sm-solid').select2({
            placeholder: 'انتخاب کنید',
            selectionCssClass: "sm border-0"
        });
        $(".select2-tags").select2({
            placeholder: 'تایپ کنید',
            tags: true
        });
    });
</script>
