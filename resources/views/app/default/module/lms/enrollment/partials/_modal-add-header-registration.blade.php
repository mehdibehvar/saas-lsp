<form class="modal sm" id="modal-chapter-enrollment" data-after-success="refresh"  action="{{ route('lms.enrollment.enroll-chapter-freely') }}" method="POST" data-jsc="ajax-form">
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-plus-square"></i>
            افزودن ثبت نام سرفصلی
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>کاربر</label>
                <select name="user_id" class="select-js-chapter-user">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->real_name }} - {{ $user->email }}</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <label>سرفصل</label>
                <select name="chapter_ids" class="select-js-chapter-index">
                    @foreach($chapters as $productId => $productChapters)
                        @foreach($productChapters['roots'] ?? [] as $chapter)
                            <option value="{{ $chapter->id }}">{{ $chapter->title }}</option>
                        @endforeach
                    @endforeach
                </select>
            </div>

            <label>
                <input type="checkbox" name="check" value="on">
                از ثبت نام رایگان این کاربر مطمئن هستم.
            </label>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">ارسال</button>
        </div>
    </div>
</form>
