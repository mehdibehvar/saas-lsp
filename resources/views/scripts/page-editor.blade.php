<meta name="updateFormUrl" content="{{ url('api/v1/marketing/page-meta/updateForm') }}">
<meta name="route_name" content="{{ Route::current()->getName() }}">
<meta name="entity_id" content="">
<meta name="entity_type" content="">

<meta name="uploader_base_url" content="{{ base_storage_url() }}">
<meta name="storage_jwt_token" content="{{ generateStorageJWTToken(auth()->id()) }}">
<meta name="attachment_storage_url" content="{{ url('api/v1/core/file-manager/storeCKEditorFiles') }}">
<meta name="user_token" content="{{ \Illuminate\Support\Facades\Cookie::get('token') }}">

<script src="{{ Vite::asset('resources/assets/js/plugins/ckeditor/ckeditor.js?v=5') }}" type="module"></script>
<script src="{{ Vite::asset('resources/assets/js/page-editor.js') }}" type="module"></script>

<div class="modal" id="modal-editor"></div>
