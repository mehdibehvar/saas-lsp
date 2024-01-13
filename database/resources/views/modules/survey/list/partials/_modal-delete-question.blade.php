<form class="modal sm" id="delete-question" method="post" action="">
    @csrf
    <div class="card">
        <div class="header">
            حذف سوال
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <label>با حذف این سوال تمام پاسخ‌های ثبت‌شده برای آن نیز حذف می‌شود. آیا ادامه می‌دهید؟ </label>
        </div>
        <div class="footer">
            <button class="btn-danger px-5 me-auto">حذف کن</button>
        </div>
    </div>
</form>
