@foreach($tabs as $tab)
    <div class="tab-item item {{ $tab['isActive'] ? 'active' : '' }}" data-tab="{{ $tab['slug'] ?? null }}">
    <i class="icon {{ $tab['icon'] ?? 'si-gear-2' }}"></i>
        <div class="text">
            <span class="title">{{ $tab['title'] ?? '' }}</span>
        </div>
    </div>
@endforeach
@section('footer')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/tabs-handler.js') }}"></script>
@endsection
