<div class="col-12 mt-2 mb-4">
    <div class="row">
        <p class="d-flex align-items-center">
            <span class="ms-3">در دسترس چه کاربرانی باشد؟</span>
            <label class="btn btn-outline-secondary sm me-auto">
                <input type="checkbox" data-jsc="checked-all" data-name="{{ $inputName }}">
                <span class="fs-14">انتخاب همه</span>
            </label>
        </p>
        @foreach($roles as $name_en => $name_fa)
            <div class="col-6 col-lg-3 col-sm-4">
                <div class="card-checked">
                    <p class="text">{{ $name_fa }}</p>
                    <input class="hide"
                           {{ isset($selectedRoles['roles']) && in_array($name_en, $selectedRoles['roles']) ? 'checked' : '' }}
                           type="checkbox" name="{{ $inputName }}[roles][]" value="{{ $name_en }}">
                </div>
            </div>
        @endforeach
    </div>
</div>
