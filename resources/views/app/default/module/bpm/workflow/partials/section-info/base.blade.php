<div class="row my-3 align-items-center">
    <div class="line-separator first">
        اطلاعات و سطح دسترسی فرایند
    </div>
    <div class="col-md-6">
        <div class="input">
            <input type="text" name="name_fa" value="{{ $workflow->name_fa }}">
            <label>نام فارسی فرایند</label>
        </div>
    </div>
    <div class="col-md-6">
        <div class="input ltr">
            <label>workflow slug</label>
            <input class="ltr" type="text" name="name_en" value="{{ $workflow->name_en }}">
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>حداکثر زمان انجام (ساعت)</label>
            <input type="text" class="ltr" name="timeout" value="{{ $workflow->timeout_in_hour }}">
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>ایجاد کنندگان مجاز</label>
            <select name="allowed_initiators[]" id="" class="select-js-can-create-tasks">
                @foreach($roles as $role)
                    <option value="{{ $role->name_en }}" {{ in_array($role->name_en, $workflow->allowed_initiators) ? 'selected' : ''}}>{{ $role->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="input-group">
            <label>مدیران این فرایند</label>
            <select name="allowed_roles[]" id="" class="select-js-can-management-tasks">
                @foreach($roles as $role)
                    <option value="{{ $role->name_en }}" {{ in_array($role->name_en, $workflow->allowed_roles) ? 'selected' : ''}}>{{ $role->name_fa }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
