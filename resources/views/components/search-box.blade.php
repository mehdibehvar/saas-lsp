<form class="{{ $parent_class }} search-box-parent sm" action="{{ request()->url() }}" method="get">
    @foreach($_GET as $key => $value)
        @if(!is_array($value) && $key !== 's')
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endif
    @endforeach
    <div class="input-group sm search-box {{ $input_class }}">
        <button class="close-btn btn sm si-cross-r" type="button"></button>
        <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
               value="{{ request()->get('s')  ?? ''}}">
        @if(isset($custom_tags) && is_array($custom_tags))
            @foreach($custom_tags as $value)
                {!! $value !!}
            @endforeach
        @endif
        <button class="search-btn sm si-search-r"></button>
    </div>
</form>
