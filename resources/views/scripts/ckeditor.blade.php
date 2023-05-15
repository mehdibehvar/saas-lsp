<script src="{{ asset('js/plugins/ckeditor/ckeditor.js?v=3') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 350px;
    }
</style>
<script>
    // TODO: .mini-editor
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
                    uploaderUrl: '{{ config('filesystems.disks.uploader.base_url') }}',
                    uploaderApiKey: '{{ generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) }}',
                    storeAttachmentUrl: '{{ route('api.storeCKEditorFiles') }}',
                    _token: '{{ csrf_token() }}',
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
