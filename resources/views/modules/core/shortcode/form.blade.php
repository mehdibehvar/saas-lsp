<form action="{{ $link }}" method="POST" class="ajax-form" data-jsc="ajax-form">
    @csrf
    @foreach($hook->fields['inputs'] as $input)
        @if($input['active'])
            <div>
                <label for="">{{ $input['label'] }}</label>
                <input type="{{ $input['type'] }}" name="{{ $input['name'] }}">
            </div>
        @endif
    @endforeach
    <button>دریافت فایل</button>
</form>
