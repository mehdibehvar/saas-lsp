@include('AppScript::jquery')
<script>var UPLOAD_URL = '{{ config('filesystems.disks.uploader.base_url') }}';</script>
@include('AppScript::jss')
{{--@include('AppScript::tooltip')--}}
@yield('footer')

