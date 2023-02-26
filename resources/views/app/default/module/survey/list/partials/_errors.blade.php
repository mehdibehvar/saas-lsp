@if($errors->any())
    <div class="alert alert-danger mb-3"  role="alert">
        @foreach($errors->all() as $error)
                {{$error}}
            <br>
        @endforeach
    </div>
@endif
