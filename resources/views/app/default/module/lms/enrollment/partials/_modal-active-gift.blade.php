<form class="modal sm" id="modal-active-gift" data-after-success="refresh" action="{{ route('lms.enrollment.gift') }}" method="POST" data-jsc="ajax-form" >
    @csrf
    <div class="card">
        <div class="header">
            <i class="icon si-user-plus"></i>
            فعالسازی دوره هدیه <span class="d-none d-sm-inline position-relative end-neg-8">برای دانشجویان قبلی</span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>هدیه به</label>
                <select name="src_product_id" id="">
                    <option value="">انتخاب کنید ...</option>
                    @foreach($onSaleProducts as $product)
                        <option value="{{ $product->id }}">دانشچویان دوره {{ $product->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group">
                <label>دوره هدیه</label>
                <select name="target_product_id" id="">
                    <option value="">انتخاب کنید ...</option>
                    @foreach($onSaleProducts as $product)
                        <option value="{{ $product->id }}">{{ $product->title }}</option>
                    @endforeach
                </select>
            </div>
            <label>
                <input type="checkbox" name="check" value="on">
                از اهدای این دوره به دانشجویان انتخابی مطمئن هستم.
            </label>
        </div>
        <div class="col-12">
            <div class="ajax-response"></div>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">انجام</button>
        </div>
    </div>
</form>
