<form class="modal sm" id="modal-active-gift" data-after-success="refresh" action="{{ safe_route('lms.enrollment.gift') }}"
    method="POST" data-jsc="ajax-form">
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-user-plus"></i>
            فعالسازی دوره هدیه <span class="d-none d-sm-inline position-relative end-neg-8">برای دانشجویان قبلی</span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>هدیه به دانشجویان دوره</label>
                {{-- <select name="src_product_id" class="select2" id="src_product_id">
                </select> --}}
                <select id="src_product_id" name="src_product_id" data-placeholder="انتخاب دوره" class="select2-standard"
                    data-class="sm" data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                </select>
            </div>
            <div class="input-group">
                <label>دوره هدیه</label>
                {{-- <select name="target_product_id" class="select2" id="target_product_id">
                </select> --}}
                <select id="target_product_id" name="target_product_id" data-placeholder="انتخاب دوره" class="select2-standard" data-class="sm"
                data-ajax_url="{{ safe_route('getAvailableForPurchase') }}"  >
               </select>
            </div>
            <label>
                <input type="checkbox" name="check" value="on">
                از اهدای این دوره به دانشجویان انتخابی مطمئن هستم.
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">انجام</button>
        </div>
    </div>
</form>
