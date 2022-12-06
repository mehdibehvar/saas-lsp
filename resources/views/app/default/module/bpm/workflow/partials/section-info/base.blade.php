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
    <div class="col-lg-6">
        <div class="input-group">
            <label>ایجاد کنندگان مجاز</label>
            <select name="allowed_initiators[]" id="" class="select-js-can-create-tasks">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ in_array($user->id, $workflow->allowed_initiators) ? 'selected' : ''}}>{{ $user->real_name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="input-group">
            <label>مدیران این فرایند</label>
            <select name="allowed_roles[]" id="" class="select-js-can-management-tasks">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ in_array($user->id, $workflow->allowed_roles) ? 'selected' : ''}}>{{ $user->real_name }}</option>
                @endforeach
            </select>
        </div>
    </div>
</div>
