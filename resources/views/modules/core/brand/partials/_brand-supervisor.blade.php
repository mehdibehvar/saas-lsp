<div class="content collapse-content padding-x padding-bottom">
    <div class="row">
        <div class="col-xl-12 col-sm-4">
            <label for="feature-type">کاربر</label>
            <select name="supervisor" id="supervisors_user_id" class="select2-template"
                    data-template="users"
                    data-ajax_url="{{ safe_route('core.user.getForSelect') }}">
            </select>
        </div>
        <div class="col-xl-12 col-sm-4">
            <label for="feature-type">نوع</label>
            <select name="type" class="select2 feature-select2" id="supervisor-type">
                @foreach($brandSupervisorsTypes as $type)
                    <option value="{{ $type['id'] }}">{{ $type['name_fa'] }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-xl-12 col-sm-4">
            <button type="button" id="add-supervisor" class="btn-success lg">
                <i class="si-plus d-none d-sm-flex"></i>
                افزودن
            </button>
        </div>
    </div>
    <div class="row mt-4" id="supervisor-container">
        @isset($brand)
            @forelse($brand->supervisors()->get() as $supervisor)
                <div class="list-row grid mx-0">
                    <div class="content mx-0">
                        <div class="scrollable">
                            <input type="hidden" name="supervisors[user_id]" value="{{$supervisor->user_id}}">
                            <input type="hidden" name="supervisors[type]" value="{{$supervisor->type->value}}">
                            <div class="list-col sm">
                                <span class="title">{{$supervisor->user->display_name}}</span>
                                <span class="subtitle">{{$supervisor->type->toPersian()}}</span>
                            </div>
                            <a href="#" class="row-icon ha-show btn-circle sm si-trash remove-supervisor"></a>
                        </div>
                    </div>
                </div>
            @empty
            @endforelse
        @endisset
    </div>
</div>

