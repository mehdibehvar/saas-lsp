<script type="module">
    $(document).ready(function () {
        $(".{{ $class ?? 'select2_user_info'}}").select2({
            data: [
                    @foreach($users as $user)
                {
                    id: {{ $user?->id }},
                    selection: '<span class="select2-custom-option"> <img class="avatar" src="{{ $user?->avatar_image['url'] ?? '' }}"> {{ $user?->real_name ?? $user?->display_name }}</span>',
                    result: '<span class="select2-custom-option"> <img class="avatar" src="{{ $user?->avatar_image['url'] ?? '' }}"> {{ $user?->real_name ?? $user?->display_name }}</span><span class="pt-2 t-subtitle ltr select2-custom-option"><i class="si-email-r icon-fix"></i>{{ $user?->email }}</span><span class="t-subtitle ltr select2-custom-option"><i class="si-smartphone-r icon-fix"></i>{{ $user?->mobile }}</span>',
                    text: '{{ ($user?->real_name ?? $user?->display_name).' - '.$user?->mobile.' - '.$user?->email }}'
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
