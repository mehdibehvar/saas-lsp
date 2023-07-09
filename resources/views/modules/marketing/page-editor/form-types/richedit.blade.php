<div class="col-12">
    <textarea name="content" class="editor"
              data-et="{{ isset($metadata) ? $metadata->getMorphClass() : '' }}"
              data-ei="{{ isset($metadata) ? $metadata->id : '' }}"
    >{!! $metadata->meta_value->content ?? ($default_value ?? null) !!}</textarea>
</div>
