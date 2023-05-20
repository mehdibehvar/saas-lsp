<div class="{{ $icon->use_count > 0 ? 'active' : '' }}"
     data-jsc="copy" data-value="{{ $icon->class }}" data-code="{{ $icon->code }}"
     data-keywords="{{ $icon->keywords ? implode(', ', $icon->keywords) : '' }}">
    <i class="{{ $icon->class }}"></i>
    <span>{{ $icon->class }}</span>
    <span class="unicode">{{ $icon->code }}</span>
    <a href="{{ route('platform.icon.edit', $icon->id) }}" class="si-edit unicode fs-15"
       style="left: auto;right: 20px"></a>
</div>
