@foreach($tabs as $tab)
    <div class="item {{ request()->query('tab', 'default') == ($tab['slug'] ?? 'default') ? 'active' : '' }}">
        <i class="icon {{ $tab['icon'] ?? 'si-gear-2' }}"></i>
        <div class="text">
            <span class="title">{{ $tab['title'] ?? 'Default Tab' }}</span>
        </div>
    </div>
@endforeach
