<?php
    $stroke_theme = '';
    if($percent < 25){
        $stroke_theme = 'var(--danger)';
    }
    else if($percent < 50){
        $stroke_theme = 'var(--warning)';
    }
    else if($percent < 75){
        $stroke_theme = 'var(--primary)';
    }
    else if($percent <= 100){
        $stroke_theme = 'var(--success)';
    }
    if(isset($theme)){
        $stroke_theme = $theme;
    }
    if(isset($stroke)){
        $stroke = 'style="stroke: '.$stroke.';"';
    }else{
        $stroke = '';
    }

    if(isset($color)){
        $color = 'fill: '.$color.';';
    }else{
        $color = '';
    }

    if(isset($fw)){
        $fw = 'font-weight: '.$fw.';';
    }else{
        $fw = '';
    }
?>

<svg viewBox="0 0 20 20" class="progress-circle {{ $margin ?? 'ms-3' }} {{ $size ?? 'sm' }}">
    <circle cx="10" cy="10" r="8" class="bg" {!! $stroke !!}></circle>
    @if($percent > 0)
        <circle cx="10" cy="10" r="8" class="percent" stroke="{{ $stroke_theme }}" fill="none" stroke-dasharray="{{3.14*(8*2)}}" stroke-dashoffset="{{3.14*(8*2) * (1 - $percent/100)}}"></circle>
    @endif
    <text class="fa-number" x="50%" y="61%" style="{!! $color,$fw !!}"><?=$percent.'٪'?></text>
</svg>
