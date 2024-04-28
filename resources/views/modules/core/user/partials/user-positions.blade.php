<div class="footer collapse-content-role">
{{--    action="{{ safe_route('core.user.update-position') }}"--}}
    <form class="card-inline row ajax-form" method="post"
          action="{{ safe_route('hr.employees.create-or-update') }}" data-jsc="ajax-form">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user->id }}">
        <input type="hidden" name="full_name" value="{{ $user->full_name }}">
        <input type="hidden" name="status" value="{{ $user->employee?->status->value }}">
        <p>صرفا برای کارمندان سازمان نقشی غیر از نقش کاربر عادی را تعریف میکنید</p>
        <div class="col-12">
            <div class="input-group">
                <label>نقش فعلی</label>
                <select name="position_id" class="select2-standard" data-ajax_url="{{ safe_route('hr.position.getForSelect', ['key' => 'id']) }}">
                    @if(!is_null($user->employee?->position))
                        <option selected value="{{ $user->employee->position->id }}">{{ $user->employee->position->name_fa }}</option>
                    @endif
                </select>
            </div>
        </div>
        <div class="col-12">
            <div class="input-group">
                <label>نقش های جایگزین</label>
                <select name="other_positions[]" multiple class="select2-standard" data-ajax_url="{{ safe_route('hr.position.getForSelect', ['key' => 'id']) }}">
                    @if(!is_null($user->employee))
                        @foreach($user->employee->otherPositions($positions) as $position)
                            <option selected value="{{ $position->id }}" >{{ $position->name_fa }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>
        <div class="col-xl-1 col-md-2 col-4">
            <button class="btn-primary w-100 sm">ذخیره</button>
        </div>
    </form>
</div>
