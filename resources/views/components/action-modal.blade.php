<form method="DELETE" action="" class="modal sm" id="action-modal"
      data-jsc="ajax-form" data-after-success="refresh" style="display: none;">
    @csrf
    <input type="hidden" name="_method" value="POST">
    <input type="hidden" name="backurl" value="">

    <div class="card mb-0">
        <div class="header">
            <div class="content-header">حذف آیتم</div>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <p class="content">آیا اطمینان دارید؟</p>
        </div>
        <div class="footer ms-auto">
            <button class="btn btn-outline-danger">حذف</button>
        </div>
    </div>
</form>
