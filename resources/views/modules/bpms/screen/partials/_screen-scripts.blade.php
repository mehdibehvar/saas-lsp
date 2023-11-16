<script  type="module">
    $(document).ready(function () {
        $('select.user').select2({
            ajax: {
                url: '/api/v1/users',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.id,
                            text: item.display_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        $('select.owner').select2({
            selectionCssClass: "sm b-0",
            ajax: {
                url: '{{ route('bpms.workflow.task.available.owners', $workflow->id) }}',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.id,
                            text: item.display_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        $('.related_to').select2({
            placeholder: 'انتخاب محصول',
            selectionCssClass: "sm",
            ajax: {
                url: '{{ route('getAvailableForPurchase') }}',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.table + '-' + item.id,
                            text: item.table_fa + ' > ' + item.title,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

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
