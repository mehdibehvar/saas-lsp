<div id="feature-template" class="col-12 d-none feature-item">
    <i class="btn-circle btn-light-secondary xs  si-cross-r delete-feature"></i>
<div class="row">
    <div class="col-6">
        <div class="input-group">
            <label for="feature-type">نوع</label>
            <select name="type" class="feature-select2" id="feature-type" >
                <option>انتخاب کنید ...</option>
            @foreach($contactTypes as $contact)
                    <option value="{{ $contact->value }}">{{ $contact->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-6">
        <div class="input-group">
            <label  for="">
                <span  class="d-none d-sm-flex feature-label">مقدار</span>
            </label>
            <input  name="" id="feature" class="text-center ltr feature-value" placeholder="..."
                value="" autocomplete="off">
        </div>
    </div>
</div>
</div>
