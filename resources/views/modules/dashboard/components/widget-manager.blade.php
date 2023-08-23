<div class="modal xl" id="widget-manager">
    <form class="card" action="{{ route('dashboard.widget.manage') }}" method="post"
          data-jsc="ajax-form" data-after-success="refresh">
        @csrf
        <div class="header bg-transparent"><i class="si-plus-square"></i>افزودن بخش</div>
        <div class="gap-0">
            <div class="card-grid-activable">
                @foreach($widgets as $widget)
                    <div>
                        <input type="checkbox" name="widgets[]" value="{{ $widget->id }}"
                               class="switch cursor-pointer" {{ $widget->is_active ? 'checked' : '' }}>
                        <i class="icon {{ FAKER('icon') }}"></i>
                        <span class="title">{{ $widget->title }}</span>
                        <div class="shape"></div>
                        <span class="badge badge-success-light sm">
                            <i class="icon si-check-r fs-14"></i>
                            فعال
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="footer justify-content-end">
            <button class="btn-primary sm">ذخیره</button>
        </div>
    </form>
</div>
