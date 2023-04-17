@include('AppScript::jquery')
<script>var UPLOAD_URL = '{{ \Illuminate\Support\Facades\Storage::getConfig()['base_url'] }}';</script>
@include('AppScript::jss')
{{--@include('AppScript::tooltip')--}}
@yield('footer')

