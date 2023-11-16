<script type="module">
    $(document).ready(function () {
        $('#allowed_initiators, .allowed_owners').select2({
            ajax: {
                url: '{{ route('hr.position.getForSelect') }}',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.name_en,
                            text: item.name_fa,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        $('#workflow_manager').select2({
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

        $('#owner_candidates').select2({
            ajax: {
                url: '{{ route('hr.employees.getForSelect') }}',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.data.map(item => {
                        return {
                            id: item.user_id,
                            text: item.full_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });
    });
</script>
