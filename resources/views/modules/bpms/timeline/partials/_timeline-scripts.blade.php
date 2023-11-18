<script type="module">
    // old version
    $(document).on('click', '.levels .menu .level, .levels .item', function () {
        let _this = $(this),
            target = _this.data('target')

        $('.all-progress .progress-level').addClass('d-none');
        $('.all-progress .' + target).removeClass('d-none')
    });
</script>
