<div class="col-lg-8 col-12">
    <div class="input-group">
        <label>دسته‌بندی</label>
        <select name="category_id" id="category_id" class="select2-standard" data-template="categories"
            data-ajax-url='/core/term/list?type=category&module=shop'>

        </select>
    </div>
</div>
<div class="col-12 col-sm-4 me-auto d-flex" id="button-box">
    <button id="start" type="button" class="btn-primary px-5 me-auto">شروع
        <i class="si-arrow-left-r"></i>
    </button>
    <a class='btn-primary px-5 me-auto' id="create-category"
     href='{{ route('core.term.list', [
        'module' => 'shop',
        'type' => 'category',
        'menu' => 'shop',
        'et' => 'shop_products',
    ]) }}'
    style="display: none;"
    >ایجاد دسته‌بندی </a>
</div>

@section('footer')
    <script type="module">
        $('#start').click(function() {
            let id = $('#category_id').val();
            window.location.href = `/shop/product/new-add-product?category_id=${id}`;
        });
    </script>
@endsection

