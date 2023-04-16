<form method="post" action="{{ route('core.term.create') }}" class="list-row-simple collapse collapsed"
      data-jsc="ajax-form" data-after-success="refresh">
    @csrf
    <div class="col-12 mb-3">
        <div class="ajax-response"></div>
    </div>
    <input type="hidden" name="type" value="{{ request()->get('type') ?? ''}}">
    <div class="row align-items-center">
        <div class="col-md-3 col-sm-6">
            <div class="input">
                <input type="text" name="name_fa">
                <label>نام فارسی</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input ltr">
                <input type="text" name="name_en">
                <label>english name</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input ltr">
                <input type="text" name="slug">
                <label>slug</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input-group">
                <label>انتخاب والد</label>
                <select name="parent_id" id="">
                    <option value="">پدر</option>
                    @foreach($allTerms as $term)
                        <option value="{{ $term->id }}">{{ $term->name_fa }} - {{ $term->name_en }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="input textarea">
                <textarea name="content" id=""></textarea>
                <label>توضیحات</label>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="input-group">
                <label>انتخاب ماژول</label>
                <select name="module" id="">
                    <option value="">انتخاب کنید</option>
                    @foreach($modules as $module)
                        <option value="{{ $module->value }}">{{ $module->toPersian() }}</option>
                    @endforeach
                </select>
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
