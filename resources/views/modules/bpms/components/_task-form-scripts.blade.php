<script type="module">
    $(function () {
        $('select.crm-user').select2({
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

        $('select.related_to').select2({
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
    });

    function taskAfterFailedAction(data) {
        let _this = data.tag,
            response = data.response;

        _this.find('#response-message')
            .html('<div class="alert bg-danger" style="line-height:34px">' + response.message + '</div>')
    }
    $(".datepicker-middle-crm").persianDatepicker({
            formatDate: "YYYY-0M-0D 12:00:00",
            cellWidth: 40,
            cellHeight: 40,
            fontSize: 16,
            showGregorianDate: 1
        });
</script>
