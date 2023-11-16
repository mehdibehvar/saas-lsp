<div class="card h-100 gap-0">
    <div class="header d-block py-3">
        <div class="row">
            <div class="col-sm-6 d-flex align-items-center gap-2">
                <i class="icon si-clipboard-text-r"></i>
                پرونده کاربر
                <span class="text-secondary-30 d-none d-md-inline">/</span>
                <span class="badge-primary-light sm rounded">ثبت دستی</span>
            </div>
            <div class="col-sm-6 d-flex justify-content-end">
                <label class="btn sm me-auto ms-2 btn-light-secondary">
                    <input type="checkbox" class="switch show-all-task" onclick="toggleClass(this, '.other-task', 'd-none')" checked="false">
                    <span class="d-none d-md-inline">نمایش </span>همه
                </label>
                @push('scripts')
                    <script type="module">
                        $(document).ready(function(){
                            $('.show-all-task').prop('checked',false);
                        });
                    </script>
                @endpush
                <button class="btn-primary sm" onclick="toggleClass(this, '.user-file-form', 'd-none')">ثبت پیگیری جدید</button>
            </div>
        </div>
    </div>
    @relativeInclude('_form')
    <div class="pt-4 gap-0">
        <div class="list-row-simple m-0 py-4 mb-4">
            <span class="t-title">
                <i class="icon si-comment-text-r"></i>
                توضیحات تسک
            </span>
            <p class="t-text text-secondary-70 d-block">پیش نیاز برنامه نویسی فلاتر آشنایی با مبانی کامپیوتر است. بقیه موارد مانند زبان دارت و مفاهیم شی گرایی در طی دوره تدریس می‌شود.</p>
        </div>
        @for($i=1;$i<=6;$i++)
            @relativeInclude('_user-file-item')
        @endfor
    </div>
</div>
