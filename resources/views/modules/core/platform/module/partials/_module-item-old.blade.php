<div class="list-row type-text post approved hover-action">
    <div class="content">
        <div class="list-col">
            <a href="{{ empty($module->route_name) ?: route($module?->route_name) }}"
               class="title sm fw-600 text-primary-dark"
               title="{{ $module->name_en }}">
                @if(!empty($module->icon_class))
                    <i class="icon {{$module->icon_class}}"></i>
                @else
                    <span class="text-danger">بدون آیکون</span>
                @endif
                {{ empty($module->name_fa) ? 'بدون نام فارسی' : $module->name_fa }}</a>
            <div class="options ha-show">
                <a href="{{ route('platform.module.edit', $module->id) }}">ویرایش</a>
                <a class="text-secondary" data-jsc="ajax-request" data-after-success="refresh"
                   data-ajax='{"route":"{{ route('platform.module.update', ["module" => $module->id]) }}","_token":"{{ csrf_token() }}","is_active":"{{$module->is_active == '1' ? '0' : '1'}}"}'>
                    تغییر وضعیت
                </a>
                <a class="text-danger" href="#"
                   data-jsc="ajax-request" data-after-success="refresh"
                   data-ajax='{"route": "{{ route('platform.module.delete', ["module" => $module->id]) }}","_token":"{{ csrf_token() }}"}'>
                    زباله‌دان
                </a>
            </div>
        </div>
        <div class="list-col flex-grow-1">
            <span class="subtitle text-secondary">
                {{ $module?->description }}
            </span>
            <span class="subtitle t-subtitle sm">{{ $module->createdAtInPersian }}</span>
        </div>
        <div class="list-col sm ltr">
            <span class="subtitle text-secondary">
                {{ \App\Core\Platform\Enums\PlatformType::tryFrom($module->type)->toPersian() }}
            </span>
        </div>
        <div class="list-col xs ltr">
            <span class="subtitle text-{{ $module->is_active ? 'success':  'danger' }}">
                {{ $module->is_active ? 'فعال':  'غیر فعال' }}
            </span>
        </div>
    </div>
</div>
