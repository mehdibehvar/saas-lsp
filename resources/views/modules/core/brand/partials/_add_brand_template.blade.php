<div id="feature-template" class="col-12 d-none feature-item"  data-type=''>
    <i class="btn-circle btn-light-secondary xs  si-cross-r delete-feature"></i>
    <div class="row">
        <div class="col-6">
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

        <div class="col-6">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">ترتیب قرارگیری</span>
                </label>
                <input  type="number" name="order" id="feature" class="text-center ltr " placeholder="..."
                        autocomplete="off">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">مقدار</span>
                </label>
                <input  name="value" id="feature" class="text-center ltr " placeholder="..."
                        autocomplete="off">
            </div>
        </div>


        <div class="col-12">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">توضیحات</span>
                </label>
                <input  name="description" id="feature" class="text-center ltr " placeholder="..."
                        autocomplete="off">
            </div>
        </div>
    </div>
</div>
