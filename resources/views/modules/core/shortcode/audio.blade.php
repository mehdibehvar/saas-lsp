@php(extract($attributes))

<audio class='{{ $class ?? '' }}' controls style='{{ isset($width) ? "width:$width" : '' }};{{ isset($height) ? "height:$height" : '' }}'>
    <source src="{{ $url }}" type='audio/mpeg'>
</audio>
