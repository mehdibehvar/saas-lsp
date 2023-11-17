
<script  type="module">
    $(function () {
        updateRelatedTo($('.related_to'))
        $(document).on('change', '.related_to', function () {
            let _this = $(this);

            updateRelatedTo(_this)
        });

        function updateRelatedTo(_this) {
            let value = _this.val(),
                values = value.split('-');
            _this.parent().find('input[name=entity_type]').val(values[0]);
            _this.parent().find('input[name=entity_id]').val(values[1]);
        }

        $(document).on('click', '.task-item', function () {
            let target = $(this).data('target');

            $(target).addClass('show').show();
        });

    });
</script>
