<script src="{{ asset('js/plugins/ckeditor/ckeditor-mini.js?v=4') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>
<script>
    document.querySelectorAll('.mini-editor').forEach(function (elm) {
        ClassicEditor
            .create(elm, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
                image: {
                    upload: {
                        types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
                    }
                },
                fileUploadAdapter: {
                    uploaderUrl: '{{ config('filesystems.disks.uploader.base_url') }}',
                    uploaderApiKey: '{{ generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) }}',
                    storeAttachmentUrl: '{{ route('api.storeCKEditorFiles') }}',
                    bearer_token: '{{ \Illuminate\Support\Facades\Cookie::get('token') }}',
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
