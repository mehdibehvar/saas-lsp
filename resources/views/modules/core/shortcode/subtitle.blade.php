@php(extract($attributes))

<h3 style="{{ isset($color) ? "color:$color;" : '' }};{{ isset($width) ? "width:$width" : '' }};{{ isset($height) ? "height:$height" : '' }}"
    class="{{ $class ?? '' }}">{!! $content !!}</h3>
