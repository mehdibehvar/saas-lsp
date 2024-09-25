@if(!empty($tabs))
    @foreach($tabs as $tab)
        <div class="item {{ request('tab') == $tab['slug'] ? 'active' : '' }}">
            <i class="icon {{ $tab['icon'] ?? 'si-gear-2' }}"></i>
            <div class="text">
                <span class="title">{{ $tab['title'] ?? '' }}</span>
            </div>
        </div>
    @endforeach
@else
    <div class="item {{ !request()->filled('tab') ? '' : 'active' }}">
        <i class="icon {{ $tab['icon'] ?? 'si-gear-2' }}"></i>
        <div class="text">
            <span class="title">تنظیمات ماژول {{ $modules[$module] ?? '' }}</span>
        </div>
    </div>
@endif
