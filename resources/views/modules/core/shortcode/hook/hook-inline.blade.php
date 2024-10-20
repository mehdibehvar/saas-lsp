<div
    class="{{ $subClass }}shortcode {{ $subClass }}theme {{ $subClass }}card {{ $subClass }}inline {{ $subClass }}flex-wrap {{ $subClass }}justify-content-space-between {{ $subClass }}bordered hook-signal"
    data-hook-signal="">
    <div class="{{ $subClass }}card-body {{ $subClass }}inline {{ $subClass }}flex-wrap-md">
        @if(! empty($hook->banner['medium_thumbnail']['url']))
            <img class="{{ $subClass }}banner {{ $subClass }}sm {{ $subClass }}m-0 {{ $subClass }}mx-auto-md"
                 src="{{ $hook->banner['medium_thumbnail']['url'] }}" alt="">
        @endif
        <div
            class="{{ $subClass }}card-body {{ $subClass }}gap-sm {{ $subClass }}text-center-md {{ $subClass }}flex-grow-1">
            <a href="{{ $hookUrl }}"
               class="{{ $subClass }}set-theme {{ $subClass }}t-title {{ $subClass }}fw-800 {{ $subClass }}text-primary">{{ $hook->title_fa }}</a>
            <small
                class="{{ $subClass }}set-theme {{ $subClass }}t-text {{ $subClass }}op-65">{!! $hook->short_description !!}</small>
        </div>
    </div>
    <button class="link-redirect {{ $subClass }}me-auto {{ $subClass }}ms {{ $subClass }}mx-auto-xxxl"
            data-redirect="{{ $hookUrl }}">
        دانلود
    </button>
</div>

<link rel="stylesheet" href="{{ Vite::asset('resources/assets/css/clients/hook/shortcode-native/style.scss') }}">
<script src="{{ Vite::asset('resources/assets/js/clients/hook/shortcode-inline.js') }}" type="module"></script>
