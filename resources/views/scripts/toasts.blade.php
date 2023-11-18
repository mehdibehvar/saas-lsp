{{--Messages--}}
@if(session()->has('success'))
    <script type="module">
        toast('{!! session()->get('success') !!}')
    </script>
@endif

{{--Errors--}}
@if($errors->any())
    <script type="module">
        @foreach($errors->all() as $error)
            toast('{!! $error !!}', 'danger')
        @endforeach
    </script>
@endif
