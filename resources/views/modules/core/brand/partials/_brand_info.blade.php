<div id="" class="col-12  feature-item"  data-type=''>
    <i class="btn-circle btn-light-secondary xs  si-cross-r delete-feature"></i>
    <div class="row">
        <div class="col-6">
            <div class="input-group">
                <label for="feature-type">نوع</label>
                <select name="type" class="select2 feature-select2" id="feature-type" >
                    @foreach($contactTypes as $contact)
                        <option value="{{ $contact->name }}" {{ $contactInfo->type == $contact ? 'selected' : '' }}>{{ $contact->toPersian() }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-6">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">لینک</span>
                </label>
                <input  name="url"
                        id="feature"
                        class="text-center ltr feature-value"
                        placeholder="..."
                        value="{{ $contactInfo->url }}"
                        autocomplete="off">
            </div>
        </div>

        <div class="col-6">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">نام کاربری</span>
                </label>
                <input  name="username"
                        id="feature"
                        class="text-center ltr "
                        placeholder="..."
                        value="{{ $contactInfo->username }}"
                        autocomplete="off">
            </div>
        </div>

        <div class="col-6">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">ترتیب قرارگیری</span>
                </label>
                <input  name="order"
                        id="feature"
                        class="text-center ltr "
                        placeholder="..."
                        value="{{ $contactInfo->order }}"
                         autocomplete="off">
            </div>
        </div>

        <div class="col-12">
            <div class="input-group">
                <label  for="">
                    <span  class="d-none d-sm-flex">توضیحات</span>
                </label>
                <input  name="description"
                        id="feature"
                        class="text-center ltr "
                        placeholder="..."
                        value="{{ $contactInfo->description }}"
                        autocomplete="off">
            </div>
        </div>

        <input  name="contact_id"
                type="hidden"
                id="feature"
                class="text-center ltr "
                placeholder="..."
                value="{{ $contactInfo->id }}"
                autocomplete="off">
    </div>
</div>
