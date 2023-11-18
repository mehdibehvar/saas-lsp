@push('scripts')
    <style>
        .select2-container .select2-selection--single .select2-selection__rendered {
            padding: 0 var(--input-padding-single) 0 20px !important
        }
    </style>
    <script type="module">
        $(document).ready(function () {
            $(document).on('change', 'input[name=source]', function (e) {
                let _this = $(this),
                    form = _this.closest('form'),
                    url = form.find('input[name=url]');

                if (url.val() == '') {
                    return;
                }

                url.val(
                    setQueryParam(url.val(), 'utm_source', _this.val())
                )
            });

            $(document).on('change', 'input[name=url]', function () {
                let _this = $(this),
                    form = _this.closest('form'),
                    utmSource = form.find('input[name=source]:checked');

                if(utmSource.val() == '') {
                    return;
                }

                _this.val(
                    setQueryParam(_this.val(), 'utm_source', utmSource.val())
                )
            })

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
