<v-uploader :simple-uploader="true" :has-preview="true" entity-type="{{ $setting->getMorphClass() }}"
            entity-id="{{ $setting->id }}" thumb-class="full-width" uploader-text="{{ $setting->title }}"
            key-name="{{ $name }}">
</v-uploader>

@if($fileUrl)
    <a target="_blank" href="{{ $fileUrl }}" class="fs-13 text-secondary-70">{{ $fileUrl }}</a>
@endif
