<form class="modal md" id="modal-new-invoice" data-after-success="refresh" action="{{ safe_route('salesflow.invoice.save') }}" method="POST" data-jsc="ajax-form" >
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-user-plus"></i>
            صدور پیش فاکتور <span class="d-none d-sm-inline position-relative end-neg-8"></span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>انتخاب کاربر</label>
                <select name="user_id" class="select2" id="src_product_id" placeholder="انتخاب کاربر">
                </select>
            </div>
            <div class="input-group">
                <p>پس از انتخاب کاربر فرم پیش فاکتور این زیر برای او با مقادیر پیشفرض پر شده رندر شود با امکاناتی که در crm داشت، فقط اینجا نیازی به نمایش فاکتورهای قبلی کاربر در زیر فرم نیست</p>
            </div>

        </div>
        <div class="footer">
            <button class="btn-primary w-100">صدور پیش فاکتور</button>
        </div>
    </div>
</form>
