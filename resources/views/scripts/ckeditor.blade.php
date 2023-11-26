@php($initItems = [
   'storage_url' => base_storage_url(),
   'storage_jwt_token' => generateStorageJWTToken(\App\Core\User\Facades\UserService::userId()),
   'endpoint_store' => route('api.storeCKEditorFiles'),
   'token' => \Illuminate\Support\Facades\Cookie::get('token')
])
<script id="initCkeditor_script" data-json="{{ @json_encode($initItems)}}"></script>

<script src="{{ Vite::asset('resources/assets/js/plugins/ckeditor/ckeditor.js') }}" type="module"></script>
<link rel="stylesheet" href="{{ Vite::asset('resources/assets/js/plugins/ckeditor/ckeditor.css') }}">
