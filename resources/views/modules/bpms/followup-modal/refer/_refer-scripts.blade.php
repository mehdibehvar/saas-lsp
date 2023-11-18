@push('modal-scripts')
    <script type="module">
        $(function() {
            $('select.users-refer').select2({
                ajax: {
                    url: '{{ route('bpms.workflow.task.available.owners', $workflow->id) }}',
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
                        console.log(availableOwnersUrl);
                        return {
                            results: results,
                        };
                    }
                }
            });
        })
    </script>
@endpush
