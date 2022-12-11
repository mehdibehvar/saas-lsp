<div class="{{ $parent_class }} search-box-parent sm">
    <form action="">
        <div class="input-group sm search-box {{ $input_class }}">
            <button class="close-btn btn sm si-cross-r"></button>
            <input class="sm" type="text" name="s" placeholder="جستجو کنید..."
                   value="{{ $_GET['s']  ?? ''}}">
            <button class="search-btn sm si-search-r"></button>
        </div>
    </form>
</div>
