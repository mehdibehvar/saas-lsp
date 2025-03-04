<v-uploader :simple-uploader="true" :has-preview="true" entity-type="{{ $entityType }}"
            entity-id="{{ $entityId }}" thumb-class="full-width" uploader-text="{{ $name }}" collection-name="image">
</v-uploader>
<input type="hidden" name="{{ $name }}">
@if($fileUrl)
    <a target="_blank" href="{{ $fileUrl }}" class="fs-13 text-secondary-70">{{ $fileUrl }}</a>
@endif
