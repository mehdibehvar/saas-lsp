<div class="input-group">
    <label>کاربران</label>
    <select name="user_id[]" id="users_list" disabled multiple class="select2">
        <option value="">انتخاب کاربر</option>
    </select>
</div>
@section('footer')
    <script src="{{Vite::asset('resources/assets/js/pages/select2/users-select2.js')}}" type="module"></script>
@endsection
