<div class="row align-items-center mt-3 mt-sm-0 position-relative" style="border: solid 1px var(--input-border);border-radius: 5px;padding: 5px 0;}">
    <i class="btn-circle btn-light-secondary xs m-0 position-absolute {{!isset($id) ? 'si-plus-r add-faculty' : 'si-cross-r delete-faculty'}}"
       style="left: -18px; top: 41px; z-index: 10;"></i>
    <div class="col-md-3">
        <div class="input-group">
            <label for="faculty_id">کاربر</label>
            <select name="faculty_id[]" id="faculty_id">
                <option value="">انتخاب کنید ...</option>
                @foreach($teachers as $teacher)
                    <option value="{{$teacher->user_id}}" {{($id ?? null) === $teacher->user_id ? 'selected' : ''}}>{{$teacher->full_name}}</option>
                @endforeach
            </select>
{{--            <select name="faculty_id[]" class="select2-template" data-template="users"--}}
{{--                    data-ajax_url="{{ route('api.users.list') }}">--}}
{{--                    @if(isset($id))--}}
{{--                        <option value="{{$id}}" selected>{{$name}}</option>--}}
{{--                    @endif--}}
{{--            </select>--}}
        </div>
    </div>
    <div class="col-sm-3 col-3">
        <div class="input-group">
            <label for="faculty_share">
                <span class="d-none d-sm-flex">درصد</span>
                <span class="d-sm-none">٪</span>
            </label>
            <input type="number" name="faculty_share[]" id="faculty_share" class="text-center ltr"
                   placeholder="سهم" value="{{$share ?? null}}" autocomplete="off">
        </div>
    </div>
    <div class="col-sm-2 col-2">
        <div class="input-group">
            <label for="faculty_type">نوع</label>
            <select name="faculty_type[]" id="faculty_type">
                @foreach(\App\Modules\LMS\Faculty\Enums\FacultyType::cases() as $case)
                    <option value="{{ $case->value }}"
                            {{ ($type ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-sm-2 col-2">
        <div class="input-group">
            <label for="faculty_level">سطح</label>
            <select name="faculty_level[]" id="faculty_level">
                @foreach(\App\Modules\LMS\Faculty\Enums\FacultyLevel::cases() as $case)
                    <option value="{{ $case->value }}"
                            {{ ($level ?? null) === $case->value ? 'selected' : '' }}>{{ $case->toPersian() }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="col-sm-2 col-6 ">
        <div class="card-checked">
            <p class="text">مدرس اصلی</p>
            <input class="hide faculty-is-main" type="checkbox" {{($is_main ?? null) ? 'checked' : ''}}>
            <input class="faculty-is-main" type="hidden" value="{{($is_main ?? null) ? 1 : 0}}" name="faculty_is_main[]" {{($is_main ?? null) ? 'checked' : ''}}/>
        </div>
    </div>
</div>