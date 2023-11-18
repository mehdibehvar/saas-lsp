@push('scripts')
    @include('Script::date-picker')
    <script type="module">
        $(document).ready(function () {
            $('textarea.pretty-json').each(function (index, element) {
                let ugly = element.value,
                    obj = JSON.parse(ugly),
                    pretty = JSON.stringify(obj, undefined, 4);
                element.value = pretty;
            })

            $('select[name=link_shortener_default_domain]').select2({
                dir: 'ltr',
                data: ['{{ setting('link_shortener_default_domain') }}'],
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
                            let name = item.name.replace('https://', '').replace('http://', '');

                            return {
                                id: item.id + ',' + name,
                                text: name,
                            };
                        });

                        return {
                            results: results,
                        };
                    }
                }
            });
            $('select[name=link_shortener_default_domain]')
                .val('{{ setting('link_shortener_default_domain') }}').trigger('change')
        })
    </script>
@endpush

