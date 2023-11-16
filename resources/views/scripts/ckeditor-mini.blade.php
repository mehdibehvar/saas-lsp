@php
$initItems=[
   'item1'=> base_storage_url(),
   'item2'=> generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()),
   'item3'=> route('api.storeCKEditorFiles'),
   'item4'=> \Illuminate\Support\Facades\Cookie::get('token') ];
@endphp

<script id="initCkeditorMini_script" data-json="{{ @json_encode($initItems)}}"></script>

<script src="{{ Vite::asset('resources/assets/js/configs/ckeditor-mini.js') }}" type="module"></script>
<style>
    .ck-editor__editable {
        min-height: 200px;
    }
</style>
