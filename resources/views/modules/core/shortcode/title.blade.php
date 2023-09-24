@php(extract($attributes))

<h2 style="{{ isset($color) ? "color:$color;" : '' }}{{ isset($width) ? "width:$width;" : '' }};{{ isset($height) ? "height:$height;" : '' }}"
    class="{{ $class ?? '' }}">{!! $content !!}</h2>
