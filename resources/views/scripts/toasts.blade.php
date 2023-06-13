{{--Messages--}}
@if(session()->has('success'))
    <script>
        toast('{!! session()->get('success') !!}')
    </script>
@endif

{{--Errors--}}
@if($errors->any())
    <script>
        @foreach($errors->all() as $error)
            toast('{!! $error !!}', 'danger')
        @endforeach
    </script>
@endif
