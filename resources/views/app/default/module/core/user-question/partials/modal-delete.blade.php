<div class="modal sm">
    <form class="card ajax-form" method="post" action=""
          data-after-success="refresh">
        <input type="hidden" name="item_id" value="">
        <div class="header text-danger" style="background: var(--danger-3)">
            <i class="icon si-trash"></i>
            حذف
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <label>
                <input type="checkbox" name="confirmation_text" value="imsure" id="dis">
                از حذف این سوال مطمئن هستم
            </label>
        </div>
        <div class="footer">
            <button type="submit" class="btn-danger w-100">حذف</button>
        </div>
    </form>
</div>
