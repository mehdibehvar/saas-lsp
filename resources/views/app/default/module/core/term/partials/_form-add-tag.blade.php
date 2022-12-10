<form method="post" action="{{ route('core.tag.create') }}" class="list-row-simple collapse collapsed">
    @csrf
    <input type="hidden" name="type" value="tag">
    <div class="row align-items-center">
        <div class="col-md-3 col-sm-6">
            <div class="input">
                <input type="text" name="name_fa">
                <label>نام فارسی</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input ltr">
                <input type="text" name="name_en" class="ltr">
                <label>english name</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input ltr">
                <input type="text" name="slug" class="ltr">
                <label>slug</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input-group">
                <label>تگ</label>
                <select name="parent_id" id="">
                    <option value="">تگ پدر</option>
                    @foreach($allTerms->where('type','tag') as $tag)
                        <option value="{{ $tag->id }}">{{ $tag->name_fa }} - {{ $tag->name_en }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6 col-12">
            <div class="input textarea">
                <textarea name="content" id=""></textarea>
                <label>توضیحات دسته بندی</label>
            </div>
        </div>
        <div class="col-md-3 col-7">
            <label><input class="switch" type="checkbox" name="is_tech" value="true"> تکنولوژی هست</label>
        </div>
        <div class="col-md-3 col-5">
            <button class="w-100 btn-success" type="submit">افزودن</button>
        </div>
    </div>
</form>
