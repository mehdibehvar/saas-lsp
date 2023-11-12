@push('scripts')
    <script>
        $(document).ready(function () {
            $('.select-type').change(function () {
                $(this).closest('.row').find('.select2').prop('disabled', true);
                $(this).closest('div').find('.select2').prop('disabled', false);
            });

            $('#users_list').select2({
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
                                text: item.real_name + " - " + item.email,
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
@endpush
