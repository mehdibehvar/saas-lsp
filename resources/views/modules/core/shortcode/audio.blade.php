@php(extract($attributes))

<audio class='{{ $class ?? '' }}' controls style='width: {{ $width ?? '' }}; border-radius: 15px;'>
    <source src="{{ $url }}" type='audio/mpeg'>
</audio>
