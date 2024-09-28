@foreach($tabs as $tab)
    <div class="item {{ request()->query('tab', '') == ($tab['slug'] ?? null) ? 'active' : '' }}"
      data-tab={{$tab['slug'] ?? null}}
     >
        <i class="icon {{ $tab['icon'] ?? 'si-gear-2' }}"></i>
        <div class="text">
            <span class="title">{{ $tab['title'] ?? '' }}</span>
        </div>
    </div>
    <script type="module">
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.item').forEach(function (tabItem) {
                tabItem.addEventListener('click', function () {
                    let tabSlug = tabItem.getAttribute('data-tab');
                    let url = new URL(window.location.href);
                    url.searchParams.set('tab', tabSlug);
                    window.history.pushState({}, '', url);
                });
            });
        });
    </script>

@endforeach
