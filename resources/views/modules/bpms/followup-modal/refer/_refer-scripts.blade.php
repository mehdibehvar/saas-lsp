@push('modal-scripts')
    <script type="module">
        $(function() {
            $('.modal-select2-ajax').each(function() {
                $(this).select2({
                    selectionCssClass: "w-100 " + $(this).data('class') + "",
                    ajax: {
                        url: $(this).data('ajax'),
                        dataType: 'json',
                        data: function(params) {
                            return {
                                s: params.term,
                            };
                        },
                        processResults: function(data) {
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
            })
        })
    </script>
@endpush
