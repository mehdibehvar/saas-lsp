<div class="modal sm">
    <form class="card ajax-form" method="post" action="https://dev.7learn.com/app/product/items/delete"
          data-after-success="refresh">
        <input type="hidden" class="item_id_input" name="item_id" value="6967">
        <div class="header text-danger" style="background: var(--danger-3)">
            <i class="icon si-trash"></i>
            حذف
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <label>
                <input type="checkbox" name="confirmation_text" value="imsure" id="dis">
                از حذف این جلسه مطمئن هستم
            </label>
        </div>
        <div class="footer">
            <button class="btn-danger w-100">حذف</button>
        </div>
    </form>
</div>
