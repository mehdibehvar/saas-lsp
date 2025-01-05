@foreach($tabs as $tab)
    <div class="tab-item item {{  $tab->isActive() ? 'active' : '' }}" data-tab="{{ $tab->getSlug()  ?? null }}">
    <i class="icon {{ $tab->getIcon() ?? 'si-gear-2' }}"></i>
        <div class="text">
            <span class="title">{{ $tab->getTitle() ?? '' }}</span>
        </div>
    </div>
@endforeach
@section('footer')
    <script type="module" src="{{ Vite::asset('resources/assets/js/pages/tabs-handler.js') }}"></script>
@endsection
