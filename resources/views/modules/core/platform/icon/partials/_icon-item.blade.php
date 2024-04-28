<div class="{{ $icon->use_count > 0 ? 'active' : '' }} hover-action"
     data-jsc="copy" data-value="{{ $icon->class }}" data-code="{{ $icon->code }}"
     data-keywords="{{ $icon->keywords ? implode(', ', $icon->keywords) : '' }}">
    <i class="{{ $icon->class }}"></i>
    <span>{{ $icon->class }}</span>
    <div class="header">
        <a href="{{ safe_route('platform.icon.edit', $icon->id) }}" class="si-edit ha-show fs-20 hoverable text-secondary-85"></a>
        <span>{{ $icon->code }}</span>
    </div>
</div>
