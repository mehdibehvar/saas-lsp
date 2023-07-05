<div class="col-12">
    <textarea name="content" class="editor"
              data-et="{{ isset($metadata) ? base64_encode(get_class($metadata)) : '' }}"
              data-ei="{{ isset($metadata) ? $metadata->id : '' }}"
    >{!! $metadata->meta_value->content ?? ($default_value ?? null) !!}</textarea>
</div>
