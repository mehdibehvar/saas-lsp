<div class="list-row">
    <div class="content">
        <div class="scrollable">
            <div class="design-system-banner checked ms-4">
                <div class="banner" style="background: {{ $theme->variables->primary }}"></div>
                <div class="footer">
                    <div style="background: {{ $theme->variables->secondary }}"></div>
                    <div style="background: {{ $theme->variables->success }}"></div>
                    <div style="background: {{ $theme->variables->warning }}"></div>
                    <div style="background: {{ $theme->variables->danger }}"></div>
                </div>
            </div>
            <div class="list-col">
                <span class="title md">{{ $theme->name_fa }}</span>
            </div>
        </div>

        <label class="btn btn-rounded {{ $theme->mode->isDark() ? 'bg-secondary text-white b-0' : '' }} sm ms-2">
            <input type="checkbox" name="{{ $theme->mode->isDark() ? 'current_dark' : 'current_light' }}"
                   data-ajax='{"route":"{{ safe_route('platform.theme.currentChange', $theme->id) }}"}'
                   data-jsc="ajax-request-onChange"
                   data-after-success="refresh" {{ $theme->is_current ? 'checked' : '' }}>
            <span>فعال</span>
        </label>
        <a href="{{ safe_route('platform.theme.edit', $theme->id) }}" class="row-icon btn-circle sm si-edit-3"></a>
        <a href="#" class="row-icon btn-circle sm si-copy-r" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('platform.theme.duplicate', $theme->id) }}","header":"کپی تم","message":"آیا قصد دارید این تم را کپی کنید؟","btn":"کپی"}'></a>
        <a href="#" class="row-icon btn-circle sm si-trash" data-jsc="modal#action-modal"
           data-modal='{"action":"{{ safe_route('platform.theme.delete', $theme->id) }}","backurl":"{{ safe_route('platform.theme.list') }}","header":"حذف تم","message":"آیا قصد دارید این تم را حذف کنید؟","btn":"حذف"}'></a>
    </div>
</div>
