<div class="countdown-circle {{ $class ?? '' }}" style="--time: {{ $time ?? '0' }}s" data-time="{{ $time ?? '0' }}" data-icon="{{ $icon ?? 'si-check-r' }}" data-finished-fn="{{ $finishedFn ?? '' }}">
    <div class="number"></div>
    <svg>
        <circle r="18" cx="20" cy="20"></circle>
    </svg>
</div>
