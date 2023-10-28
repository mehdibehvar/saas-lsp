<script>
    $(document).ready(function () {
        $(".{{ $class ?? 'select2_user_avatar'}}").select2({
            data: [
                    @foreach($users as $user)
                {
                    id: {{ $user?->id }},
                    selection: '<div class="select2-custom-option"> <img class="avatar" src="{{ $user?->avatar_url }}"> {{ $user?->real_name ?? $user?->display_name }}</div>',
                    result: '<div class="select2-custom-option"> <img class="avatar" src="{{ $user?->avatar_url }}"> {{ $user?->real_name ?? $user?->display_name }}</div>',
                    text: '{{ $user?->real_name ?? $user?->display_name }}'
                },
                @endforeach

            ],
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.result;
            },
            templateSelection: function (data) {
                return data.selection;
            }
        })
    })
</script>
