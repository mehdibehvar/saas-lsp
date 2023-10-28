@php
    if (empty($percent)){
        $percent = 0;
    }
    if($percent <= 99){
        $stroke_theme = 'var(--primary)';
    }
    else if($percent = 100){
        $stroke_theme = 'var(--success)';
    }
@endphp

<svg viewBox="0 0 20 20" class="progress-circle {{ $class ?? '' }} {{ $margin ?? 'ms-3' }} {{ $size ?? 'sm' }}">
    <circle cx="10" cy="10" r="8" class="bg" {!! isset($stroke) ? 'style="stroke: '.$stroke.';"' : '' !!}></circle>
    @if($percent > 0)
        <circle cx="10" cy="10" r="8" class="percent" stroke="{{ $theme ?? $stroke_theme }}" fill="none"
                stroke-dasharray="{{3.14*(8*2)}}" stroke-dashoffset="{{3.14*(8*2) * (1 - $percent/100)}}"></circle>
    @endif
    <text x="50%" y="61%"
          style="{!! (isset($color) ? 'fill: '.$color.';' : ''),(isset($fw) ? 'font-weight: '.$fw.';' : '') !!}">{{ to_persian($percent) }}٪</text>
</svg>
