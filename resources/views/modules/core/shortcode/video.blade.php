@php(extract($attributes))

<video width="{{ $width ?? '' }}" height="{{ $height ?? '' }}" class="{{ $class ?? '' }}" id="{{ $id ?? '' }}" controls preload="auto">
    <source src="{{ $url }}" type="video/mp4" />
</video>
