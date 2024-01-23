<div class="d-none {{ $subClass }}shortcode {{ $subClass }}card {{ $subClass }}p-sm {{ $subClass }}gap-md {{ $subClass }}bordered hook-signal" data-hook-signal="{{ $clientUrl}}/hook/{{ $hook->slug }}/signal?type=view">
    @include('modules.core.shortcode.hook._partials._header')
    @if($showLoginForm)
        @include('modules.core.shortcode.hook.hook-login')
    @else
        @include('modules.core.shortcode.hook._partials._form')
    @endif
</div>
<link rel="stylesheet" href="{{ Vite::asset('resources/assets/css/clients/hook/shortcode-native/style.scss') }}">
<script src="{{ Vite::asset('resources/assets/js/clients/hook/shortcode.js') }}" type="module"></script>
