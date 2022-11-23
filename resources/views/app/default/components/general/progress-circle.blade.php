<?php
    $stroke_bg = '';
    if($percent < 25){
        $stroke_bg = 'var(--danger)';
    }
    else if($percent < 50){
        $stroke_bg = 'var(--warning)';
    }
    else if($percent < 75){
        $stroke_bg = 'var(--primary)';
    }
    else if($percent <= 100){
        $stroke_bg = 'var(--success)';
    }
?>
<svg viewBox="0 0 20 20" class="progress-circle sm ms-3 d-none d-md-flex">
    <circle cx="10" cy="10" r="8" class="bg"></circle>
    <circle cx="10" cy="10" r="8" class="percent" stroke="{{ $stroke_bg }}" fill="none" stroke-dasharray="{{3.14*(8*2)}}" stroke-dashoffset="{{3.14*(8*2) * (1 - $percent/100)}}"></circle>
    <text x="50%" y="61%"><?=PERSIAN_NUMBER($percent).'٪'?></text>
</svg>
