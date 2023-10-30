@push('scripts')
    <script>
        $(document).ready(function () {
            $('select[name=domain_id]').select2({
                dir: 'ltr',
                ajax: {
                    url: '{{ route('core.shortlink.domains') }}',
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
                                text: item.name.replace('https://', '').replace('http://', ''),
                            };
                        });

                        return {
                            results: results,
                        };
                    }
                }
            });
        })
    </script>
@endpush
