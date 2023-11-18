@push('scripts')
    @include('Script::date-picker')
    <script type="module">
        $(document).ready(function () {
            $('#applicable_products').select2({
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
                                id: item.table + ',' + item.id,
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
    </script>
@endpush
