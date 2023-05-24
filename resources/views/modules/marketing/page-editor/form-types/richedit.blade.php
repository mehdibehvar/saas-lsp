<div class="col-12">
    <textarea name="content" class="editor">{!! $metadata->meta_value->content ?? ($default_value ?? null) !!}</textarea>
</div>
<style>
    .ck-editor__editable {
        min-height: 350px;
    }
</style>
<script>
    document.querySelectorAll('.editor').forEach(function (elm) {
        ClassicEditor
            .create(elm, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
                image: {
                    upload: {
                        types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
                    }
                },
                video: {
                    upload: {
                        // TODO: check video mimetypes.
                        types: ['mp4'],
                    }
                },
                fileUploadAdapter: {
                    uploaderUrl: 'https://up.7learn.com/dev',
                    uploaderApiKey: 'eyJ0eXBlIjoiSldUIiwiYWxnIjoiU0hBMjU2In0.eyJpZCI6NiwiZXhwIjoxNjg0OTEzMzY1fQ.YpF1AGbEGM0LbZqlL1fvmVVyCHVPH6qdhBvpIPmOo_4',
                    storeAttachmentUrl: 'http://7learn.localhost/api/v1/core/file-manager/storeCKEditorFiles',
                    _token: 'or6SSZaZr64K0tzccuqrtqkpK5lAAulOHFl1r0Xv',
                    entity_type: $(elm).data('et'),
                    entity_id: $(elm).data('ei'),
                },
            })
            .then(editor => {
                window.editor = editor;
            })
            .catch(error => {
                console.error(error.stack);
            });
    });
</script>
