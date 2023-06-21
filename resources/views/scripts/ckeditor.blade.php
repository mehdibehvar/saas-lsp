<script src="{{ asset('js/plugins/ckeditor/ckeditor.js?v=5') }}"></script>
<style>
    .ck-editor__editable {
        min-height: 350px;
    }
</style>
<script>
    initCkeditor(
        '{{ base_storage_url() }}',
        '{{ generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()) }}',
        '{{ route('api.storeCKEditorFiles') }}',
        '{{ \Illuminate\Support\Facades\Cookie::get('token') }}'
    );
</script>
