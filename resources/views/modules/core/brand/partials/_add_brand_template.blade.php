<div id="feature-template" class="row d-none feature-item align-items-center mt-3 mt-sm-0 position-relative"
    style="border: solid 1px var(--input-border);border-radius: 5px;padding: 5px 0;}">
    <i class="btn-circle btn-light-secondary xs  si-cross-r delete-feature"></i>
    <div class="col-sm-6">
        <div class="input-group">
            <label for="feature-type">نوع</label>
            <select name="type" class="feature-select2" id="feature-type" >
                <option>انتخاب کنید ...</option>
                @foreach($contactTypes as $contact)
                    <option value="{{ $contact->name }}">{{ $contact->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-sm-6">
        <div class="input-group">
            <label  for="">
                <span  class="d-none d-sm-flex feature-label">لینک</span>
            </label>
            <input  name="url" id="feature" class="text-center ltr feature-value" placeholder="..."
                value="" autocomplete="off">
        </div>
    </div>

    <div class="col-sm-6">
        <div class="input-group">
            <label  for="">
                <span  class="d-none d-sm-flex feature-label">نام کاربری</span>
            </label>
            <input  name="username" id="feature" class="text-center ltr feature-value" placeholder="..."
                    value="" autocomplete="off">
        </div>
    </div>

    <div class="col-sm-6">
        <div class="input-group">
            <label  for="">
                <span  class="d-none d-sm-flex feature-label">ترتیب قرار گیری</span>
            </label>
            <input  name="order" id="feature" class="text-center ltr feature-value" placeholder="..."
                    value="" autocomplete="off">
        </div>
    </div>

    <div class="col-sm-12">
        <div class="input-group">
            <label  for="">
                <span  class="d-none d-sm-flex feature-label">توضیحات</span>
            </label>
            <input  name="description" id="feature" class="text-center ltr feature-value" placeholder="..."
                    value="" autocomplete="off">
        </div>
    </div>
</div>
