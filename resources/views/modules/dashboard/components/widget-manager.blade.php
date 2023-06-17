<div class="modal sm" id="widget-manager">
    <div class="card">
        <div class="header"><i class="si-plus-square"></i>افزودن بخش</div>
        <div class="content p-0 gap-0">
            <form action="{{ route('dashboard.widget.manage') }}" method="post"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf

                @foreach($widgets as $widget)
                    <div class="list-row">
                        <div class="content">
                            <div class="scrollable">
                                <i class="icon xs si-arrows-move-2-r hoverable"></i>
                                <span class="title md">{{ $widget->title }}</span>
                            </div>
                            <input type="checkbox" name="widgets[]" value="{{ $widget->id }}"
                                   class="switch cursor-pointer" {{ $widget->is_active ? 'checked' : '' }}>
                        </div>
                    </div>
                @endforeach

                <div class="list-row py-4 px-4">
                    <button class="btn-primary sm">ذخیره</button>
                </div>

            </form>
        </div>
    </div>
</div>
