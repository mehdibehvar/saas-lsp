<div class="modal sm" id="widget-manager">
    <div class="card">
        <div class="header"><i class="si-plus-square"></i>افزودن بخش</div>
        <div class="content p-0 gap-0">
            <form action="{{ route('dashboard.widget.manage') }}" method="post"
                  data-jsc="ajax-form" data-after-success="refresh">
                @csrf

                @foreach($widgets as $widget)
                    <div>
                        <input type="checkbox" name="widgets[]" value="{{ $widget->id }}"
                               class="switch cursor-pointer" {{ $widget->is_active ? 'checked' : '' }}>
{{--                        <i class="icon {{ FAKER('icon') }}"></i>--}}
                        <img src="{{ $widget->payload['thumbnail'] }}" alt="">
                        <span class="title">{{ $widget->title }}</span>
                        <div class="shape"></div>
                        <div class="toggle-input"></div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="footer justify-content-end">
            <button class="btn-primary sm">ذخیره</button>
        </div>
    </form>
</div>
