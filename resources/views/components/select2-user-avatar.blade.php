@php($class = $class ?? 'select2_user_avatar')
<script type="module">
    $(document).ready(function () {
        $(".{{ $class }}").select2({
            data: [
                    @foreach($users as $user)
                {
                    id: {{ $user?->id }},
                    selection: '<div class="select2-custom-option"> <img class="avatar" src="{{ $user?->avatar_image['url'] ?? '' }}"> {{ $user?->real_name ?? $user?->display_name }}</div>',
                    result: '<div class="select2-custom-option"> <img class="avatar" src="{{ $user?->avatar_image['url'] ?? '' }}"> {{ $user?->real_name ?? $user?->display_name }}</div>',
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
        $(".{{ $class }}").each(function () {
            $(this).val($(this).data('selected'));
            $(this).trigger('change');
        });
    })
</script>
